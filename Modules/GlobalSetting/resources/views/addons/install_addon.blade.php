@extends('admin.master_layout')
@section('title')
    <title>{{ __('Install Addon') }}</title>
@endsection
@section('admin-content')
    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Install Addon') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Settings') => route('admin.settings'),
                __('Install Addon') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>{{ __('Install Addon') }}</h4>
                                <div class="card-header-action">
                                    @adminCan('addon.view')
                                        <a href="{{ route('admin.addons.view') }}" class="btn btn-success"><i
                                                class="fas fa-plug"></i>
                                            {{ __('Manage Addons') }}</a>
                                    @endadminCan
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @if ($addonFiles)
                                        <div class="col-12">
                                            <hr>
                                            @foreach ($addonFiles as $fileName => $jsonInfo)
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                @if (is_object($jsonInfo))
                                                                    <p>{{ __('Name') }}: {{ $jsonInfo->name }}</p>
                                                                    <p>{{ __('Description') }}: {{ $jsonInfo->description }}
                                                                    </p>
                                                                    <p>{{ __('Author') }}: {{ $jsonInfo?->author?->name }}
                                                                    </p>
                                                                    <p>{{ __('Email') }}:
                                                                        {{ $jsonInfo?->author?->email }}</p>
                                                                    <p>{{ __('Version') }}: {{ $jsonInfo->version }}</p>
                                                                    <p>{{ __('Last Update') }}:
                                                                        {{ $jsonInfo->last_update }}</p>
                                                                @endif
                                                            </div>

                                                            <div class="col-12">
                                                                <div
                                                                    class="d-flex justify-items-center justify-content-between ">
                                                                    <form
                                                                        action="{{ route('admin.addons.install.start') }}"
                                                                        method="post" id="installForm" class="installForm">
                                                                        @csrf
                                                                        <button class="btn btn-primary">
                                                                            {{ __('Start Install Process') }}
                                                                        </button>
                                                                    </form>

                                                                    <a href="javascript:;" data-bs-toggle="modal"
                                                                        data-bs-target="#deleteModal" onclick="deleteData()"
                                                                        class="btn btn-danger">{{ __('Delete Update File') }}</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="col-12">
                                            <div class="box">
                                                <form id="updateForm" method="POST" enctype="multipart/form-data" class="d-flex justify-content-center">
                                                    @csrf
                                                    <input class="drag-input" type="file" data_btn_text="{{__('Browse')}}"
                                                        placeholder="{{__('drag and drop file here')}}" accept="application/zip"
                                                        name="zip_file" />
                                                    <button type="submit" class="btn btn-primary upload-btn"><i class="fa fa-upload"></i>
                                                        {{ __('Upload') }}</button>
                                                </form>
                                                <div class="progress mt-3 d-none">
                                                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="5"
                                                        aria-valuemin="0" aria-valuemax="100">0%</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
    <x-admin.delete-modal />
    <div tabindex="-1" role="dialog" id="verificationModal" class='modal fade'>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Addon Purchase Key') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input placeholder="{{__('Your Purchase Key')}}" type="text" name="purchase_key" class="form-control">
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <x-admin.button variant="danger" type="button" data-bs-dismiss="modal" text="{{ __('Close') }}" />
                    <x-admin.button variant="success" type="button" text="{{ __('Install') }}" id="verifyButton" />
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" href="{{asset('backend/css/dragable-input.css')}}">
@endpush

@push('js')
    <script src="{{ asset('backend/js/resumable.min.js') }}"></script>
    <script>
        "use strict";

        function deleteData() {
            $("#deleteForm").attr("action", "{{ url('admin/settings/addons/delete') }}")
        }
        let max_upload_size = "{{ $max_upload_size }}";
        let chunk_upload_size = 2 * 1024 * 1024;

        let resumable = new Resumable({
            target: "{{ route('admin.addons.store') }}",
            query: {
                _token: '{{ csrf_token() }}'
            },
            fileType: ['zip'],
            chunkSize: Math.min(max_upload_size, chunk_upload_size),
            headers: {
                'Accept': 'application/json'
            },
            testChunks: false,
            throttleProgressCallbacks: 1,
        });


        $('#updateForm').on('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const files = formData.getAll('zip_file');

            if (files.length > 0 && files[1]?.name == 'Modules.zip') {
                resumable.addFile(files[1]);
            } else {
                toastr.error("{{ __('Invalid Addon File Structure') }}");
            }
        });
        resumable.on('fileAdded', function(file) {
            showProgress();
            resumable.upload();
        });

        resumable.on('fileProgress', function(file) {
            updateProgress(Math.floor(file.progress() * 100));
        });

        resumable.on('fileSuccess', function(file, response) {
            toastr.success("{{ __('Uploaded successfully.') }}");
            window.location.href = "{{ route('admin.addons.install') }}"
        });

        resumable.on('fileError', function(file, response) {
            toastr.error("{{ __('Upload failed') }}");
        });

        let progress = $('.progress');
        let upload_btn = $('.upload-btn');

        function showProgress() {
            progress.find('.progress-bar').css('width', '0%');
            progress.find('.progress-bar').html('0%');
            progress.find('.progress-bar').removeClass('bg-success');
            progress.removeClass('d-none');
            upload_btn.attr('disabled',true).toggleClass('disabled');
        }

        function updateProgress(value) {
            progress.find('.progress-bar').css('width', `${value}%`)
            progress.find('.progress-bar').html(`${value}%`)

            if (value === 100) {
                progress.find('.progress-bar').addClass('bg-success');
            }
        }

        function hideProgress() {
            progress.addClass('d-none');
            upload_btn.attr('disabled',false).toggleClass('disabled');
        }

        //drag and drop script
        (function($) {
            /**
             * Create drag and drop element.
             */
            var customDragandDrop = function(element) {
                $(element).addClass("kwt-file__input");
                var element = $(element).wrap(
                    `<div class="kwt-file"><div class="kwt-file__drop-area"><span class='kwt-file__choose-file ${
				element.attributes.data_btn_text
					? "" === element.attributes.data_btn_text.textContent
						? ""
						: "kwt-file_btn-text"
					: ""
			}'>Browse</span>${element.outerHTML}</span><span class="kwt-file__msg">${
				"" === element.placeholder ? "or drop files here" : `${element.placeholder}`
			}</span><div class="kwt-file__delete"></div></div></div>`
                );
                var element = element.parents(".kwt-file");

                // Add class on focus and drage enter event.
                element.on("dragenter focus click", ".kwt-file__input", function(e) {
                    $(this).parents(".kwt-file__drop-area").addClass("is-active");
                });

                // Remove class on blur and drage leave event.
                element.on("dragleave blur drop", ".kwt-file__input", function(e) {
                    $(this).parents(".kwt-file__drop-area").removeClass("is-active");
                });

                // Show filename when change file.
                element.on("change", ".kwt-file__input", function(e) {
                    let filesCount = $(this)[0].files.length;
                    let textContainer = $(this).next(".kwt-file__msg");
                    if (1 === filesCount) {
                        let fileName = $(this).val().split("\\").pop();
                        textContainer
                            .text(fileName)
                            .next(".kwt-file__delete")
                            .css("display", "block");
                    } else {
                        textContainer.text(
                            `${
						"" === this[0].placeholder
							? "or drop files here"
							: `${this[0].placeholder}`
					}`
                        );
                        $(this)
                            .parents(".kwt-file")
                            .find(".kwt-file__delete")
                            .css("display", "none");
                    }
                });

                // Delete selected file.
                element.on("click", ".kwt-file__delete", function(e) {
                    let deleteElement = $(this);
                    deleteElement.parents(".kwt-file").find(`.kwt-file__input`).val(null);
                    deleteElement
                        .css("display", "none")
                        .prev(`.kwt-file__msg`)
                        .text(
                            `${
						"" ===
						$(this).parents(".kwt-file").find(".kwt-file__input")[0].placeholder
							? "or drop files here"
							: `${
                    									$(this).parents(".kwt-file").find(".kwt-file__input")[0].placeholder
                    							  }`
					}`
                        );
                });
            };

            $.fn.kwtFileUpload = function(e) {
                var _this = $(this);
                $.each(_this, function(index, element) {
                    customDragandDrop(element);
                });
                return this;
            };
        })(jQuery);

        // Plugin initialize
        jQuery(document).ready(function($) {
            $(".drag-input").kwtFileUpload();

            $(document).on('submit', '#installForm', function(e) {
                e.preventDefault()
                $('#verificationModal').modal('show')
            })
            $(document).on('click', '#verifyButton', function(e) {
                e.preventDefault()
                const key = $('[name="purchase_key"]').val()
                $.ajax({
                    url: "{{ route('admin.addons.verify') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        key: key
                    },
                    beforeSend: function() {
                        $('#verifyButton').attr('disabled', 'disabled')
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#installForm').removeAttr('id', 'installForm').submit()
                        } else {
                            $('#verificationModal').modal('hide')
                            toastr.error(response.message);
                        }
                        $('#verifyButton').removeAttr('disabled')
                    },
                    error: function (xhr, status, error) {
                        $('#verifyButton').removeAttr('disabled');
                        
                        if (xhr.responseJSON?.errors) {
                            $.each(xhr.responseJSON.errors, function (key, value) {
                                toastr.error(value);
                            });
                        } else if (xhr.responseJSON?.message) {
                            toastr.error(xhr.responseJSON.message);
                        }
                    }
                })
            })
        });
    </script>
@endpush
