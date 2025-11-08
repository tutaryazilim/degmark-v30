@extends('admin.master_layout')
@section('title')
    <title>{{ __('System Update') . ' - ' . $setting->app_name ?? 'Websolutionsus' }}</title>
@endsection
@section('admin-content')
    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('System Update') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Settings') => route('admin.settings'),
                __('System Update') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                @if ($zipLoaded)
                                    @if (!$files)
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="box">
                                                    <form id="updateForm" method="POST" enctype="multipart/form-data"
                                                        class="d-flex justify-content-center">
                                                        @csrf
                                                        <input class="drag-input" type="file"
                                                            data_btn_text="{{ __('Browse') }}"
                                                            placeholder="{{ __('drag and drop file here') }}"
                                                            accept="application/zip" name="zip_file" />
                                                        <button class="btn btn-primary"><i class="fa fa-upload"></i>
                                                            {{ __('Upload') }}</button>
                                                    </form>
                                                    <div class="progress mt-3 d-none">
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                            role="progressbar" aria-valuenow="5" aria-valuemin="0"
                                                            aria-valuemax="100">0%</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($files)
                                        <div class="row">
                                            <div class="my-3 border col-12">
                                                <h2 class="pt-2">{{ __('Available Update File Structure') }}</h2>
                                                <hr>
                                                <ul class="mt-3 list-group file-preview-box">
                                                    @foreach ($files as $file)
                                                        <li class="list-group-item">{{ $file }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex justify-items-center justify-content-between ">
                                                    <form action="{{ route('admin.system-update.redirect') }}"
                                                        method="post">
                                                        @csrf
                                                        <button class="btn btn-primary">
                                                            {{ __('Start Update Process') }}
                                                        </button>
                                                    </form>

                                                    <a href="javascript:;" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal" onclick="deleteData()"
                                                        class="btn btn-danger">{{ __('Delete Update File') }}</a>
                                                </div>
                                            </div>
                                    @endif
                                @else
                                    <div class="row">
                                        <div class="col-12 d-flex justify-content-center">
                                            <h1>{{ __('PHP Extension Zip Not Loaded, Please Enable this first and then try again.') }}
                                            </h1>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <x-admin.delete-modal />
@endsection

@push('css')
    <link rel="stylesheet" href="{{asset('backend/css/dragable-input.css')}}">
@endpush

@push('js')
    <script src="{{ asset('backend/js/resumable.min.js') }}"></script>
    <script>
        "use strict";

        function deleteData() {
            $("#deleteForm").attr("action", "{{ url('admin/system-update/delete') }}")
        }
        let max_upload_size = "{{ $max_upload_size }}";
        let chunk_upload_size = 2 * 1024 * 1024;

        let resumable = new Resumable({
            target: '{{ route('admin.system-update.store') }}',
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


        $('#updateForm').on('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const files = formData.getAll('zip_file');

            if (files.length > 0 && files[1]?.name == 'update.zip') {
                resumable.addFile(files[1]);
            } else {
                toastr.error("{{ __('Invalid Update File Structure') }}");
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
            window.location.href = "{{ route('admin.system-update.index') }}"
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
            upload_btn.attr('disabled', true).toggleClass('disabled');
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
            upload_btn.attr('disabled', false).toggleClass('disabled');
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
        });
    </script>
@endpush
