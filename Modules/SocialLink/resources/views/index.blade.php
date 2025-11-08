@extends('admin.master_layout')
@section('title')
    <title>{{ __('Social Links') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Social Links') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Social Links') => '#',
            ]" />

            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Social Links')" />
                                <div>
                                    <x-admin.add-button href="javascript:;" data-bs-toggle="modal" data-bs-target="#itemModal" />
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('SN') }}</th>
                                                <th>{{ __('Icon') }}</th>
                                                <th>{{ __('Name') }}</th>
                                                <th>{{ __('Link') }}</th>
                                                <th class="text-center">{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($socialLinks as $link)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td> <i class="{{ $link->icon }}"></i></td>
                                                    <td>{{ $link->title }}</td>
                                                    <td>{{ $link->link }}</td>
                                                    <td class="text-center">
                                                        <div>
                                                            <x-admin.edit-button href="javascript:;" onclick="editItemData({{ $link->id }}, '{{ $link->icon }}','{{ $link->title }}', '{{ $link->link }}')" />
                                                            <x-admin.delete-button :id="$link->id" onclick="deleteData" />
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <x-empty-table :name="__('Social Links')" route="admin.social-link.create"
                                                    create="no" :message="__('No data found!')" colspan="6"/>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="float-right">
                                    {{ $socialLinks->onEachSide(0)->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
        <div tabindex="-1" role="dialog" id="itemModal" class="modal fade">
            <div class="modal-dialog" role="document">
                <form class="modal-content" id="ItemForm" action="{{ route('admin.social-link.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('Add New') }}</h5>
                        <button type="button" class="btn-close itemModalClose"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <x-admin.form-input id="itemIcon" class="custom-icon-picker" name="icon" label="{{ __('Icon') }}" placeholder="{{ __('Enter Icon') }}" autocomplete="off" required="true"/>
                        </div>
                        <div class="form-group">
                            <x-admin.form-input id="itemName" name="title" label="{{ __('Name') }}" placeholder="{{ __('Enter Name') }}" required="true"/>
                        </div>
                        <div class="form-group">
                            <x-admin.form-input id="itemLink" name="link" label="{{ __('Link') }}" placeholder="{{ __('Enter Link') }}" required="true"/>
                        </div>

                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <x-admin.button variant="danger" class="itemModalClose" :text="__('Close')" />
                        <x-admin.button type="submit" class="submit-btn" :text="__('Save')" />
                    </div>
                </form>
            </div>
        </div>
        <x-admin.delete-modal />
@endsection
@push('js')
    <script>
        "use strict"

        function deleteData(id) {
            $("#deleteForm").attr("action", '{{ url('/admin/social-link/') }}' + "/" + id);
        }
        "use strict"
        $('.itemModalClose').on('click', function() {
            $("#ItemForm").attr("action", "{{ url('/admin/social-link') }}");
            $("#itemModal .modal-title").text("{{ __('Add New') }}");
            $(".submit-btn").text("{{ __('Save') }}");
            $("#itemIcon").val('');
            $("#itemName").val('');
            $("#itemLink").val('');
            $('#itemModal').modal('hide');
        });

        "use strict"

        function editItemData(id, icon,title, link) {
            $("#ItemForm").attr("action", "{{ url('/admin/social-link') }}" + '/' + id);
            $("#itemModal .modal-title").text("{{ __('Edit Link') }}");
            $(".submit-btn").text("{{ __('Update') }}");
            $("#itemIcon").val(icon);
            $("#itemName").val(title);
            $("#itemLink").val(link);
            // Show the modal
            var itemModal = new bootstrap.Modal(document.getElementById('itemModal'), {
                backdrop: 'static',
                keyboard: false
            });
            itemModal.show();
        }
        "use strict"

        function changeStatus(id) {
            var isDemo = "{{ env('APP_MODE') ?? 'LIVE' }}"
            if (isDemo == 'DEMO') {
                toastr.error("{{ __('This Is Demo Version. You Can Not Change Anything') }}");
                return;
            }
            $.ajax({
                type: "put",
                data: {
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('/admin/social-link/status-update') }}" + "/" + id,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    //
                }
            });
        }

    </script>
@endpush
