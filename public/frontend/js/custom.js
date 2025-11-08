(function ($) {
    "use strict";
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $(document).ready(function () {
        // global form submission handler
        function globalFormSubmission(formSelector) {
            $(document).on("submit", formSelector, function (e) {
                e.preventDefault();
                const form = $(formSelector);
                const formData = form.serialize();
                const button = form.find(".common_btn");
                const previousBtnContent = button.html();

                $.ajax({
                    url: form.attr("action"),
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    beforeSend: function () {
                        button
                            .html('<i class="fas fa-spinner fa-spin"></i>')
                            .attr("disabled", true);
                    },
                    success: (response) => {
                        if (response.success) {
                            form.find("input, textarea").val("");
                            toastr.success(response.message);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: (error) => {
                        let messages = error.responseJSON?.message;
                        if (messages && typeof messages === "object") {
                            $.each(messages, function (key, value) {
                                if (Array.isArray(value)) {
                                    value.forEach((msg) => toastr.error(msg));
                                } else {
                                    toastr.error(value);
                                }
                            });
                        } else if (Array.isArray(messages)) {
                            messages.forEach((msg) => toastr.error(msg));
                        } else {
                            toastr.error(messages || basic_error_message);
                        }
                    },
                    complete: function () {
                        button.html(previousBtnContent).removeAttr("disabled");
                    },
                });
            });
        }
        // newsletter form submit
        globalFormSubmission("#newsletter-form");
        globalFormSubmission("#subscriber-form");
        globalFormSubmission("#contact-form");

        $(".select2").select2();
        $(".tags").tagify();
        tinymce.init({
            selector: ".summernote",
            menubar: false,
            plugins:
                "anchor autolink charmap link lists searchreplace visualblocks wordcount ",
            toolbar:
                "blocks fontsize | bold italic underline | link | align lineheight | numlist bullist",
            tinycomments_mode: "embedded",
            tinycomments_author: "Author name",
            mergetags_list: [
                {
                    value: "First.Name",
                    title: "First Name",
                },
                {
                    value: "Email",
                    title: "Email",
                },
            ],
        });

        //wishlist method
        $(document).on("click", ".add_wishlist", function (e) {
            e.preventDefault();
            const slug = $(this).data("slug");

            $.ajax({
                url: `${base_url}/wishlist/${slug}`,
                type: "GET",
                dataType: "json",
                success: (response) => {
                    if (response.success) {
                        $(this).find("i").toggleClass("fas far");
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: (data) => {
                    const errorMessage =
                        data.responseJSON?.message || basic_error_message;
                    toastr.error(errorMessage);
                },
            });
        });

        $(document).on("click", ".eye", function (e) {
            e.preventDefault();
        
            var targetSelector = $(this).data('target');
            var $input = $(targetSelector);
        
            if ($input.length) {
                var type = $input.attr('type') === 'password' ? 'text' : 'password';
                $input.attr('type', type);
                $(this).find('i').toggleClass('fa-eye fa-eye-slash');
            }
        });
    });
})(jQuery);
