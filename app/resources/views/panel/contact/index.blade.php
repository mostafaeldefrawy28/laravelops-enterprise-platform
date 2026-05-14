@extends('layout.panel-header')

@section('content')
<main class="yb-main-content" style="direction: rtl;">
    <section>
        <div class="uk-container">
            <h2 class="yb-section-title uk-margin-remove-bottom">رسائل التواصل</h2>
            <p class="uk-text-muted uk-margin-remove-top">قائمة بجميع الرسائل المرسلة عبر نموذج التواصل.</p>

            @if(session('success'))
                <div class="uk-alert uk-alert-success" data-uk-alert>
                    {{ session('success') }}
                </div>
            @endif

            <div class="uk-overflow-auto uk-margin-top">
                <table class="uk-table uk-table-divider uk-table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الهاتف</th>
                            <th>التاريخ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $message)
                            <tr>
                                <td>{{ $messages->firstItem() + $loop->index }}</td>
                                <td>{{ $message->name ?? '-' }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->phone }}</td>
                                <td>{{ $message->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <a href="{{ route('contact.show', $message->id) }}" class="uk-button uk-button-primary uk-button-small">عرض</a>
                                    <form action="{{ route('contact.destroy', $message->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('هل أنت متأكد من حذف الرسالة؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="uk-button uk-button-danger uk-button-small">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="uk-text-center">لا توجد رسائل في الوقت الحالي.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="uk-margin-top">
                {{ $messages->links() }}
            </div>
        </div>
    </section>
</main>
@endsection

@extends('layout.panel-footer')