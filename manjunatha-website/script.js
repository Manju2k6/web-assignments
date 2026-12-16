$(function () {
  $("#year").text(new Date().getFullYear());
  // Click or press Enter on a resume heading to show or hide its section
  $(".toggle").attr("tabindex", 0).on("click keydown", function (e) {
    if (e.type === "click" || e.key === "Enter") $(this).next().slideToggle();
  });
  $("#print").on("click", function () { window.print(); });
});
