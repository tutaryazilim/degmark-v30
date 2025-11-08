const csrfToken = $('meta[name="csrf-token"]').attr("content");


Dropzone.autoDiscover = false;

const myDropzone = new Dropzone("#myDropzone", {
    url: `${base_url}/products/documents/upload?category=${categorySlug}`,
    chunking: true,
    forceChunking: true,
    parallelUploads: 3,
    maxFiles: maxFiles,
    maxFilesize: maxFilesize,
    chunkSize: chunkSize,
    retryChunks: true,
    retryChunksLimit: 3,
    addRemoveLinks: true,
    dictDefaultMessage: dictDefaultMessage,
    headers: {
        "X-CSRF-TOKEN": csrfToken,
    },
    acceptedFiles: "image/png,image/jpeg,image/jpg,video/mp4,video/webm,audio/mp3,audio/mpeg,audio/wav,application/zip,application/x-zip-compressed,application/x-rar-compressed,application/vnd.rar",
    accept: function (file, done) {


        if (uploadsFiles >= maxFiles) {
            done("Upload limit reached. Remove a file to add another.");
        } else {
            uploadsFiles++;
            done();
        }
    },
    init: function () {
        this.on("sending", function (file, xhr, formData) {
            formData.append("originalMimeType", file.type);
        });
        this.on("addedfile", function (file) {
            file.previewElement.style.display = "none";
            createListItem(file);
        });

        this.on("uploadprogress", function (file, progress) {
            const progressBar = document.querySelector(
                `#progress-${file.upload.uuid}`
            );
            if (progressBar) progressBar.style.width = `${progress}%`;
        });

        this.on("success", function (file, response) {
            if (!response.success) {
                uploadsFiles--;
            }
            toastr[response.success ? "success" : "warning"](response.message);
            removeFile(file.upload.uuid);
            uploadListItem(response);
            optionAppend(response);
        });

        this.on("error", function (file, errorMessage, xhr) {
            let message = failedMessage;
            if (xhr?.response) {
                try {
                    const response = JSON.parse(xhr.response);
                    message = response.message || "Upload failed due to a server error.";
                } catch (e) {
                    message = errorMessage;
                }
            }else if(file.upload.total > maxUploadSize){
                message = maxFileSizeMessage;
            }else if(uploadsFiles >= maxFiles){
                message = uploadsLimitMessage;
            }
            toastr.error(message);
            updateProgressBar(file.upload.uuid, false);
        });
    },
    params: function (files, xhr, chunk) {
        return {
            dzuuid: chunk.file.upload.uuid,
            dzchunkindex: chunk.index,
            dztotalfilesize: chunk.file.size,
            dzchunksize: this.options.chunkSize,
            dztotalchunkcount: chunk.file.upload.totalChunkCount,
            dzchunkbyteoffset: chunk.index * this.options.chunkSize,
        };
    },
});

function updateProgressBar(uuid, success) {
    const listItem = document.querySelector(`#file-${uuid}`);
    if (!listItem) return;

    const progressBar = listItem.querySelector(".progress-bar");
    progressBar.classList.remove("progress-bar-animated", "bg-primary");
    progressBar.classList.add(success ? "bg-success" : "bg-danger");
    progressBar.style.width = "100%";
}
// Function to get file icon
function getIcon(fileType) {
    let fileIcon = "fa-file";
    if (fileType.startsWith("image/")) fileIcon = "fa-file-image";
    else if (fileType.startsWith("video/")) fileIcon = "fa-file-video";
    else if (fileType.startsWith("audio/")) fileIcon = "fa-file-audio";
    else if (fileType.endsWith("pdf")) fileIcon = "fa-file-pdf";
    else if (fileType.startsWith("text/")) fileIcon = "fa-file-alt";
    else if (fileType.startsWith("application/")) fileIcon = "fa-file-archive";
    return fileIcon;
}

// Create list item
function createListItem(file) {
    const fileIcon = getIcon(file.type);
    const listItem = document.createElement("li");
    listItem.className =
        "list-group-item file-list-item d-flex align-items-center justify-content-between";
    listItem.id = `file-${file.upload.uuid}`;
    listItem.innerHTML = `
            <div class="w-100">
                <div class="d-flex align-items-center">
                    <i class="fas ${fileIcon} fs-3 me-3 text-primary"></i>
                    <span>${file.name} <span class="file-size">${getFileSize(
        file
    )}</span></span>
                </div>
                <div class="progress me-3" style="width:100%; height: 5px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                        role="progressbar" style="width: 0%;" id="progress-${
                            file.upload.uuid
                        }"></div>
                </div>
            </div>
            <button class="btn btn-outline-danger btn-sm justify-content-end ms-3"
                    onclick="removeFile('${file.upload.uuid}')">
                <i class="fas fa-times"></i>
            </button>`;
    document.getElementById("fileList").appendChild(listItem);
}
// upload list item
function uploadListItem(data) {
    const fileIcon = getIcon(data.mime_type);
    const listItem = document.createElement("li");
    listItem.className =
        "list-group-item file-list-item d-flex align-items-center justify-content-between";
    listItem.id = `upload-file-${data.id}`;
    listItem.innerHTML = `
            <div class="w-100">
                <div class="d-flex align-items-center">
                    <i class="fas ${fileIcon} fs-3 me-3 text-primary"></i>
                    <span>${data.name} <span class="file-size">${getFileSize(
        data
    )}</span></span>
                </div>
                <div class="progress me-3" style="width:100%; height: 5px;">
                    <div class="progress-bar progress-bar-striped bg-success" 
                        role="progressbar" style="width: 100%;"></div>
                </div>
            </div>
            <button type="button" class="btn btn-danger btn-sm justify-content-end ms-3"
                    onclick="deleteFile('${data.id}')">
                <i class="fas fa-trash"></i>
            </button>`;
    document.getElementById("fileList").appendChild(listItem);
}

//option append
function optionAppend(data){
    var option = `<option class="" value="${data.id}">${data.name} ${getFileSize(data)}</option>`;
    var extension = data.extension;
    if(['jpg','jpeg','png'].includes(extension)){
        $("#thumbnail").append(option).trigger('change');
        $("#preview_image").append(option).trigger('change');
        $("#screenshots").append(option).trigger('change');
    }
    if(['mp3', 'mpeg', 'wav'].includes(extension)){
        $("#preview_audio").append(option).trigger('change');
    }
    if(['mp4','webm'].includes(extension)){
        $("#preview_video").append(option).trigger('change');
    }

    if(mainFileTypes.split(',').includes(extension)){
        $("#main_file").append(option).trigger('change');
    }
}

// Get file size
function getFileSize(file) {
    const size = file.size;
    const i = size === 0 ? 0 : Math.floor(Math.log(size) / Math.log(1024));
    return `(${(size / Math.pow(1024, i)).toFixed(2)} ${
        ["B", "KB", "MB", "GB", "TB"][i]
    })`;
}

// Remove file from list
function removeFile(uuid) {
    const file = myDropzone.files.find((f) => f.upload.uuid === uuid);

    if (file) {
        // Cancel the upload if it's in progress
        myDropzone.cancelUpload(file);
        myDropzone.removeFile(file);
    }

    // Remove the file from the UI list
    const listItem = document.getElementById(`file-${uuid}`);
    if (listItem) {
        listItem.remove();
    }
}

function deleteFile(id) {
    $.ajax({
        type: "delete",
        data: {
            _token: csrfToken,
        },
        url: `${base_url}/products/documents/delete/${id}?category=${categorySlug}`,
        beforeSend: function () {
            $(`#upload-file-${id}`)
                .find("button")
                .attr("disabled", true)
                .html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
                );
        },
        success: function (response) {
            if (response.success) {
                $(`#upload-file-${id}`).remove();
                $("#thumbnail").find(`option[value=${id}]`).remove().trigger('change');
                $("#preview_image").find(`option[value=${id}]`).remove().trigger('change');
                $("#preview_audio").find(`option[value=${id}]`).remove().trigger('change');
                $("#preview_video").find(`option[value=${id}]`).remove().trigger('change');
                $("#screenshots").find(`option[value=${id}]`).remove().trigger('change');
                $("#main_file").find(`option[value=${id}]`).remove().trigger('change');
                toastr.success(response.message);
                uploadsFiles--;
            } else {
                toastr.warning(response.message);
            }
        },
        error: function (err) {
            if (err.responseJSON && err.responseJSON.message) {
                toastr.error(err.responseJSON.message);
            } else {
                toastr.error(globalErrorMessage);
            }
        },
    });
}

$(document).ready(function() {
    $(".file-icon").each(function() {
        let mimeType = $(this).data("mime");
        let fileIcon = getIcon(mimeType);
        $(this).addClass(fileIcon);
    });

    $('#screenshots').on('change', function() {
        var selectedOptions = $(this).find('option:selected').length;
        if (selectedOptions > maxScreenshots) {
            toastr.error(maxScreenshotsMessage);
            var selected = $(this).find('option:selected').last();
            selected.prop('selected', false);
            $(this).trigger('change');
        }
    });
});