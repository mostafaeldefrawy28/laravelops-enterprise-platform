@extends('layout.panel-header')

@section('content')
<main class="yb-main-content" style="direction: rtl;">
    <section>
        <div class="uk-container">
            <h2 class="yb-section-title uk-margin-remove-bottom">تفاصيل الرسالة</h2>
            <p class="uk-text-muted uk-margin-remove-top">معلومات كاملة حول الرسالة المستلمة.</p>

            <ul class="uk-list uk-list-divider">
                <li><strong>الاسم:</strong> {{ $contactMessage->name ?? '-' }}</li>
                <li><strong>البريد الإلكتروني:</strong> {{ $contactMessage->email }}</li>
                <li><strong>رقم الهاتف:</strong> {{ $contactMessage->phone }}</li>
                <li><strong>التاريخ:</strong> {{ $contactMessage->created_at->format('Y-m-d H:i') }}</li>
                <li><strong>الرسالة:</strong>
                    <p class="uk-margin-small-top uk-text-large">{!! nl2br(e($contactMessage->message)) !!}</p>
                </li>
            </ul>

            <div class="uk-margin-top">
                <a href="{{ route('contact.index') }}" class="uk-button uk-button-default">رجوع</a>
            </div>
        </div>
    </section>
</main>
@endsection

@extends('layout.panel-footer')