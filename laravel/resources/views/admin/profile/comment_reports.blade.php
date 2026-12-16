@extends('admin.profile')
@section('title')
    Quản lý báo cáo bình luận chương
@endsection
@section('moderator_profile_component')
<div class="p-2 mt-2">
    <h2 class="text-center mb-3">Danh sách báo cáo nội dung</h2>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.report_list') }}">Chương truyện</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.fiction_report_list') }}">Truyện (Fiction)</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.series_report_list') }}">Series</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.comment_report_list') }}">Bình luận chương</a>
        </li>
    </ul>

    @if (session()->has('error'))
        <div class="alert alert-danger">
            {{ session()->get('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0" style="padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session()->get('success') }}
        </div>
    @endif

    <form class="row g-2 mb-3" role="search" method="get" action="{{ route('admin.comment_report_list') }}">
        <div class="col-md-7">
            <input class="form-control" type="search" name="q" value="{{ $keyword ?? '' }}" placeholder="Tìm kiếm lý do báo cáo, nội dung bình luận, người bình luận, người báo cáo" aria-label="Search">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="status">
                <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
                <option value="unsolved" {{ ($status ?? '') === 'unsolved' ? 'selected' : '' }}>Chưa xử lý</option>
                <option value="solved" {{ ($status ?? '') === 'solved' ? 'selected' : '' }}>Đã xử lý</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-success" type="submit">Tìm kiếm</button>
        </div>
    </form>

    <div class="table-responsive-md">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Người báo cáo</th>
                    <th>Bình luận bị báo cáo</th>
                    <th>Nội dung báo cáo</th>
                    <th>Thời gian</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    @php
                        $comment = $report->commentReported;
                        $chapter = $comment?->chapter;
                        $fiction = $chapter?->fiction;
                    @endphp
                    <tr>
                        <td>{{ ($reports->currentPage() - 1) * $reports->perPage() + $loop->iteration }}</td>
                        <td>{{ $report->userReported->username ?? 'Người dùng đã xóa' }}</td>
                        <td style="max-width: 300px;">
                            @if ($comment)
                                <div class="mb-1">
                                    <strong>Người bình luận:</strong> {{ $comment->user->username ?? 'Không rõ' }}
                                </div>
                                <div class="border rounded p-2 bg-light mb-1" style="white-space: pre-wrap;">{{ $comment->content }}</div>
                                @if ($chapter && $fiction)
                                    <small class="text-muted">
                                        Tại: <a href="{{ route('fiction.detail', $fiction->id) }}">{{ $fiction->fiction_name }}</a>
                                        - <a href="{{ route('chapter.detail', $chapter->id) }}">{{ $chapter->chapter_name }}</a>
                                    </small>
                                @endif
                            @else
                                <span class="text-muted fst-italic">Bình luận đã bị xóa</span>
                            @endif
                        </td>
                        <td style="max-width: 300px; white-space: pre-wrap;">{{ $report->description }}</td>
                        <td>{{ $report->created_at }}</td>
                        <td>
                            @if ($report->is_solved)
                                <span class="badge bg-success">Đã xử lý</span>
                            @else
                                <span class="badge bg-warning text-dark">Chưa xử lý</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                @if ($chapter)
                                    <a class="btn btn-sm btn-primary" href="{{ route('chapter.detail', $chapter->id) }}">
                                        Xem chương
                                    </a>
                                @endif

                                @if ($moderator->permission === 'user_moderator')
                                    <form method="post" action="{{ route('admin.comment_report_solve', $report->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm {{ $report->is_solved ? 'btn-secondary' : 'btn-success' }}">
                                            {{ $report->is_solved ? 'Mở lại' : 'Đánh dấu đã xử lý' }}
                                        </button>
                                    </form>

                                    @if ($comment)
                                        <button type="button"
                                            class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteCommentModal"
                                            data-id="{{ $comment->id }}"
                                            onclick="get_delete_comment_id(this)">
                                            Xóa bình luận
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Chưa có báo cáo bình luận nào</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $reports->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Xác nhận xóa bình luận -->
<div class="modal" id="deleteCommentModal" tabindex="-1" aria-labelledby="deleteCommentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteCommentModalLabel">Xác nhận xóa bình luận này?</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Hành động này sẽ xóa vĩnh viễn bình luận (cùng các phản hồi con) và các báo cáo liên quan, không thể hoàn tác.
            </div>
            <div class="modal-footer">
                <button type="button" id="confirm_delete_comment_btn" onclick="confirm_delete_comment(this)" class="btn btn-danger">Xác nhận xóa</button>
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
    const BASE_URL = "{{ url('/') }}";
    const CSRF_TOKEN = "{{ csrf_token() }}";

    function get_delete_comment_id(btn) {
        document.getElementById('confirm_delete_comment_btn').setAttribute('data-id', btn.getAttribute('data-id'));
    }

    async function confirm_delete_comment(btn) {
        const id = btn.getAttribute('data-id');
        if (!id) {
            alert('Không tìm thấy bình luận cần xóa.');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Đang xóa...';

        try {
            const response = await fetch(`${BASE_URL}/admin/delete_comment/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Xóa bình luận thất bại.');
            }

            window.location.reload();
        } catch (error) {
            alert(error.message || 'Có lỗi xảy ra khi xóa bình luận.');
            btn.disabled = false;
            btn.textContent = 'Xác nhận xóa';
        }
    }
</script>
@endsection
