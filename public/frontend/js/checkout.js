(function($) {
    $(document).ready(function() {
        $(document).on("click", ".place-order-btn", function(e) {
            e.preventDefault();
            const button = $(this);
            const previousBtnContent = $(this).html();
            const url = $('.payment-method.active').data("url");

            $.ajax({
                url: url,
                type: "POST",
                dataType: "json",
                beforeSend: function() {
                    $("#show_currency_notifications .alert-warning").addClass(
                        "d-none");
                    button.html('<i class="fas fa-spinner fa-spin"></i>').attr(
                        "disabled", true);
                },
                success: (response) => {
                    if (response.success) {
                        window.location.href =
                            `${base_url}/payment?order_id=${response.order_id}`;
                    } else {
                        if (response.supportCurrency) {
                            $("#show_currency_notifications .alert-warning").html(
                                response.supportCurrency).removeClass("d-none");
                        }
                        toastr.warning(response.message);
                        button.html(previousBtnContent).removeAttr("disabled");
                    }
                },
                error: (data) => {
                    const errorMessage = data.responseJSON?.message ||
                        basic_error_message;
                    toastr.error(errorMessage);
                    button.html(previousBtnContent).removeAttr("disabled");
                }
            });
        });
    });
})(jQuery);