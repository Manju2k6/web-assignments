$("#reg").on("submit", function (e) {
  var phone = $("[name=phone]").val().trim();
  if (!/^[6-9][0-9]{9}$/.test(phone)) {
    e.preventDefault();
    $("#error").text("Enter a 10-digit mobile number starting with 6, 7, 8 or 9.");
  }
});
