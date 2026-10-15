#!/bin/sh
set -eu

pipeline_file="${1:-.gitlab-ci.yml}"

fail()
{
    printf 'CI policy verification failed: %s\n' "$1" >&2
    exit 1
}

require_literal()
{
    description="$1"
    literal="$2"
    grep -Fq -- "$literal" "$pipeline_file" || fail "$description"
}

reject_pattern()
{
    description="$1"
    pattern="$2"
    if grep -Eq -- "$pattern" "$pipeline_file"; then
        fail "$description"
    fi
}

test -f "$pipeline_file" || fail "pipeline file is missing"

require_literal "merge request pipelines are not enabled" 'CI_PIPELINE_SOURCE == "merge_request_event"'
# These are literal GitLab expressions, not shell variables.
# shellcheck disable=SC2016
require_literal "branch push pipelines are not enabled" 'CI_PIPELINE_SOURCE == "push" && $CI_COMMIT_BRANCH'
# shellcheck disable=SC2016
require_literal "duplicate branch pipelines are not suppressed" '$CI_OPEN_MERGE_REQUESTS'
require_literal "Trivy is not configured to fail on findings" '--severity HIGH,CRITICAL --exit-code 1'
require_literal "the application PHPUnit suite is missing" 'phpunit-app.xml'
require_literal "the import application PHPUnit suite is missing" 'phpunit-import.xml'
require_literal "Composer app audit is missing" 'composer-app-audit.json'
require_literal "Composer import audit is missing" 'composer-import-audit.json'
require_literal "NPM audit is missing" 'npm-audit.json'
require_literal "Terraform formatting is not enforced" 'fmt -check -recursive -diff'
require_literal "Terraform init is not backend-free and lockfile-readonly" 'init -backend=false -input=false -lockfile=readonly'
require_literal "Terraform validation is missing" 'validate -no-color'
require_literal "the required aggregate gate is missing" 'gate:required:'

workflow_block="$(sed -n '/^workflow:/,/^default:/p' "$pipeline_file")"
merge_request_line="$(printf '%s\n' "$workflow_block" | grep -nF "    - if: '\$CI_PIPELINE_SOURCE == \"merge_request_event\"'" | cut -d: -f1)"
open_merge_request_line="$(printf '%s\n' "$workflow_block" | grep -nF "    - if: '\$CI_PIPELINE_SOURCE == \"push\" && \$CI_COMMIT_BRANCH && \$CI_OPEN_MERGE_REQUESTS'" | cut -d: -f1)"
branch_line="$(printf '%s\n' "$workflow_block" | grep -nF "    - if: '\$CI_PIPELINE_SOURCE == \"push\" && \$CI_COMMIT_BRANCH'" | cut -d: -f1)"
web_line="$(printf '%s\n' "$workflow_block" | grep -nF "    - if: '\$CI_PIPELINE_SOURCE == \"web\"'" | cut -d: -f1)"
if ! { \
    test "$merge_request_line" -lt "$open_merge_request_line" \
        && test "$open_merge_request_line" -lt "$branch_line" \
        && test "$branch_line" -lt "$web_line"; \
}; then
    fail "workflow rules are ordered incorrectly"
fi
next_workflow_line=$((open_merge_request_line + 1))
printf '%s\n' "$workflow_block" | sed -n "${next_workflow_line}p" \
    | grep -Fq '      when: never' \
    || fail "push pipelines with an open merge request are not disabled"

reject_pattern "allow_failure weakens a mandatory job" '^[[:space:]]*allow_failure:[[:space:]]*true([[:space:]]|$)'
reject_pattern "a command is made non-blocking with || true" '\|\|[[:space:]]*true([[:space:]]|$)'
reject_pattern "validation pipelines must not push container images" '^[[:space:]]*-[[:space:]]*docker[[:space:]]+push([[:space:]]|$)'
reject_pattern "validation pipelines must not authenticate to a registry" '^[[:space:]]*-[[:space:]]*docker[[:space:]]+login([[:space:]]|$)'
reject_pattern "validation pipelines must not apply Kubernetes resources" '^[[:space:]]*-[[:space:]]*kubectl[[:space:]]+apply([[:space:]]|$)'
reject_pattern "validation pipelines must not run Terraform plan or apply" 'terraform([^[:alnum:]]|[[:space:]])+(plan|apply)([[:space:]]|$)'
reject_pattern "validation pipelines must not invoke Argo CD" '^[[:space:]]*-[[:space:]]*argocd[[:space:]]'

gate_block="$(sed -n '/^gate:required:/,$p' "$pipeline_file")"
for required_job in \
    validate:pipeline-policy \
    validate:env \
    validate:composer \
    terraform:fmt \
    terraform:validate \
    validate:dockerfile \
    lint:yaml \
    lint:php \
    lint:shell \
    lint:compose \
    test:applications \
    test:mysql-migrations \
    test:frontend \
    build:runtime-image \
    security:secrets \
    security:composer \
    security:npm \
    security:container-image
do
    printf '%s\n' "$gate_block" | grep -Fq -- "    - $required_job" \
        || fail "gate:required does not depend on $required_job"
done

printf 'CI policy verification passed for %s.\n' "$pipeline_file"
