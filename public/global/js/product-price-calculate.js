$(document).ready(function() {
    calculateRegularPrice(isFeeTypePercentage);
    calculateExtendedPrice(isFeeTypePercentage);
});

function calculateRegularPrice(percentage) {
    var licenseFee = parseFloat($('#regular_license_fee').val()) || 1;
    $('#regular_license_fee').val(licenseFee);

    var buyerFee = parseFloat($('#regular_buyer_fee').val()) || 0;
    if(percentage){
        var fee = (licenseFee * buyerFee) / 100;
        var regularPrice = licenseFee + fee;
    }else{
        var regularPrice = licenseFee + buyerFee;
    }
    $('#regular_price').val(regularPrice);
}

function calculateExtendedPrice(percentage) {
    var licenseFee = parseFloat($('#extent_license_fee').val()) || 1;
    $('#extent_license_fee').val(licenseFee);
    var buyerFee = parseFloat($('#extended_buyer_fee').val()) || 0;
    if(percentage){
        var fee = (licenseFee * buyerFee) / 100;
        var regularPrice = licenseFee + fee;
    }else{
        var regularPrice = licenseFee + buyerFee;
    }
    $('#extended_price').val(regularPrice);
}