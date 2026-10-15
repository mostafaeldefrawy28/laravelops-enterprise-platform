#!/bin/sh
set -eu

unset CDPATH
script_directory="$(dirname -- "$0")"
repository_root="$(cd -- "$script_directory/../.." && pwd)"
verifier="$repository_root/scripts/ci/verify-pipeline.sh"
pipeline="$repository_root/.gitlab-ci.yml"
temporary_directory="$(mktemp -d)"
trap 'rm -rf "$temporary_directory"' EXIT HUP INT TERM

"$verifier" "$pipeline"

expect_rejection()
{
    scenario="$1"
    candidate="$2"
    if "$verifier" "$candidate" >/dev/null 2>&1; then
        printf 'Negative CI policy test unexpectedly passed: %s\n' "$scenario" >&2
        exit 1
    fi
    printf 'Negative CI policy test passed: %s\n' "$scenario"
}

sed 's/--severity HIGH,CRITICAL --exit-code 1/--severity HIGH,CRITICAL --exit-code 0/' \
    "$pipeline" > "$temporary_directory/trivy-nonblocking.yml"
expect_rejection "Trivy uses exit code zero for HIGH/CRITICAL findings" \
    "$temporary_directory/trivy-nonblocking.yml"

cp "$pipeline" "$temporary_directory/allow-failure.yml"
printf '\nnegative:allow-failure:\n  allow_failure: true\n  script: [":" ]\n' \
    >> "$temporary_directory/allow-failure.yml"
expect_rejection "a mandatory job permits failure" "$temporary_directory/allow-failure.yml"

cp "$pipeline" "$temporary_directory/publication.yml"
printf '\nnegative:publication:\n  script:\n    - docker push example.invalid/image:test\n' \
    >> "$temporary_directory/publication.yml"
expect_rejection "a validation pipeline publishes an image" "$temporary_directory/publication.yml"

sed 's/CI_PIPELINE_SOURCE == "merge_request_event"/CI_PIPELINE_SOURCE == "schedule"/' \
    "$pipeline" > "$temporary_directory/no-merge-request.yml"
expect_rejection "merge request workflow support is removed" \
    "$temporary_directory/no-merge-request.yml"

sed '/    - security:container-image$/d' "$pipeline" \
    > "$temporary_directory/missing-security-gate.yml"
expect_rejection "the required gate omits the container scan" \
    "$temporary_directory/missing-security-gate.yml"

printf 'All negative CI policy tests passed.\n'
