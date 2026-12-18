/* IzuTrix theme: photo picker for the "Page content" box */
jQuery(function ($) {
  $(document).on("click", ".iz-pick", function (e) {
    e.preventDefault();
    var w = $(this).closest(".iz-img");
    var fr = wp.media({ title: "Choose a photo", button: { text: "Use this photo" }, multiple: false, library: { type: "image" } });
    fr.on("select", function () {
      var a = fr.state().get("selection").first().toJSON();
      w.find("input").val(a.id);
      w.find("img").attr("src", a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url);
    });
    fr.open();
  });
  $(document).on("click", ".iz-reset", function (e) {
    e.preventDefault();
    var w = $(this).closest(".iz-img");
    w.find("input").val("");
    w.find("img").attr("src", w.data("def"));
  });
});
