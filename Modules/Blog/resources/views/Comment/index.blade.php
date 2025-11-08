@extends('admin.master_layout')
@section('title')
    <title>{{ __('Blog Comments') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            {{-- Breadcrumb --}}
            <x-admin.breadcrumb title="{{ __('Blog Comments') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Blog Comments') => '#',
            ]" />
            <div class="section-body">
                <div class="mt-4 row">
                    @adminCan('blog.comment.update')
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form onchange="$(this).trigger('submit')"
                                    action="{{ route('admin.update-general-setting') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <label class="d-flex align-items-center mb-0">
                                        <input type="hidden" value="inactive" name="comments_auto_approved"
                                            class="custom-switch-input">
                                        <input {{ $setting->comments_auto_approved == 'active' ? 'checked' : '' }}
                                            type="checkbox" value="active" name="comments_auto_approved"
                                            class="custom-switch-input">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">{{ __('Comments Auto Approved') }}</span>
                                    </label>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endadminCan
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Blog Comments')" />
                            </div>
                            <div class="card-body">
                                <div class="table-responsive max-h-400">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('SN') }}</th>
                                                <th>{{ __('Comment') }}</th>
                                                <th>{{ __('Post') }}</th>
                                                <th>{{ __('Author') }}</th>
                                                <th>{{ __('Email') }}</th>
                                                @adminCan('blog.comment.update')
                                                    <th width="10%">{{ __('Status') }}</th>
                                                @endadminCan
                                                @if (checkAdminHasPermission('blog.comment.view') || checkAdminHasPermission('blog.comment.delete'))
                                                    <th width="15%">{{ __('Action') }}</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($comments as $comment)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>
                                                        {{ Str::limit($comment?->comment, 30, '...') }}
                                                    </td>
                                                    <td><a target="_blank"
                                                            href="{{ route('single.blog', $comment?->post?->slug) }}">{{ $comment?->post?->title }}</a>
                                                    </td>
                                                    <td>
                                                        {{ $comment?->name }}
                                                        @if ($comment?->is_admin)
                                                            <small
                                                                class="badge badge-info py-1">{{ __('Admin') }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ $comment?->email }}
                                                    </td>
                                                    @adminCan('blog.comment.update')
                                                        <td>
                                                            <input onchange="changeStatus({{ $comment?->id }})"
                                                                id="status_toggle" type="checkbox"
                                                                {{ $comment?->status ? 'checked' : '' }} data-toggle="toggle"
                                                                data-onlabel="{{ __('Active') }}"
                                                                data-offlabel="{{ __('Inactive') }}" data-onstyle="success"
                                                                data-offstyle="danger">
                                                        </td>
                                                    @endadminCan
                                                    @if (checkAdminHasPermission('blog.comment.view') ||
                                                            checkAdminHasPermission('blog.comment.delete'))
                                                        <td>
                                                            @adminCan('blog.comment.view')
                                                                <a href="{{ route('admin.blog-comment.show', $comment?->post?->id) }}"
                                                                    class="btn btn-success btn-sm"><i class="fa fa-eye"
                                                                        aria-hidden="true"></i></a>
                                                            @endadminCan
                                                            @adminCan('blog.comment.delete')
                                                                <x-admin.delete-button :id="$comment?->id" onclick="deleteData" />
                                                            @endadminCan
                                                        </td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <x-empty-table :name="__('Blog Comments')" route="admin.blog-comment.index"
                                                    create="no" :message="__('No data found!')" colspan="7"></x-empty-table>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="float-right">
                                    {{ $comments->onEachSide(3)->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @adminCan('blog.comment.delete')
        <x-admin.delete-modal />
    @endadminCan
@endsection

@push('js')
    <script>
        'use strict';

        @adminCan('blog.comment.delete')
        function deleteData(id) {
            $("#deleteForm").attr("action", '{{ url('/admin/blog-comment/') }}' + "/" + id)
        }
        @endadminCan

        @adminCan('blog.comment.update')
        function changeStatus(id) {
            $.ajax({
                type: "put",
                data: {
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('/admin/blog-comment/status-update') }}" + "/" + id,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    if (err.responseJSON && err.responseJSON.message) {
                        toastr.error(err.responseJSON.message);
                    } else {
                        toastr.error("{{ __('Something went wrong, please try again') }}");
                    }
                }
            });
        }
        @endadminCan
    </script>
@endpush