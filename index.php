<?php
/**
 * Refine Skin & Body Clinic — Homepage
 * Premium redesign with PHP includes, Tailwind CSS, GSAP, and Swiper.js
 */
$metaTitle = "Skin Clinic & Dermatologist in Kampala | Refine Clinic";
$metaDescription = "Three skin clinics in Kampala, at Forest Mall, Kabalagala and Bukoto. See a dermatologist for acne, dark spots, eczema or hair loss. Consultation fee $20.";
$canonicalUrl = "https://refineskinandbody.com/";
?>
<?php include 'includes/head.php'; ?>

<!-- Preloader -->
<div id="preloader" class="preloader">
    <div class="preloader-spinner"></div>
</div>

<?php include 'includes/header.php'; ?>

<main>
<h1 style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap">Skin clinic in Kampala and Juba: dermatology, laser and aesthetic care</h1>
    <?php include 'includes/hero.php'; ?>
    <?php include 'includes/empathy.php'; ?>
    <?php include 'includes/home-extras.php'; ?>
    <?php include 'includes/services.php'; ?>
    <?php include 'includes/video-testimonials.php'; ?>
    <?php include 'includes/happy-patients.php'; ?>
    <?php include 'includes/testimonials.php'; ?>
    <?php include 'includes/faq.php'; ?>
    <?php include 'includes/appointment-form.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>

<?php include 'includes/scripts.php'; ?>

<script src="https://brandingpioneers.in/site-capture.js" data-token="cmwmlsqxv001kojgqyt69led0" data-forms="direct" data-cc="256" async></script><!-- bp-site-capture -->
<!-- Sends a copy of each booking to Adfix Growth. The current form and CRM stay as they are. -->
<script>
(function () {
  var URL = "https://growth.adfix.site/api/v1/site/957a160c-c33b-42a9-abe5-4156bae55096/enquiry";
  document.querySelectorAll('form[action*="formester.com"]').forEach(function (form) {
    var note = document.createElement("p");
    note.textContent = "By sending this form you agree that Refine may contact you about your enquiry.";
    note.style.cssText = "font-size:12px;opacity:.7;text-align:center";
    form.appendChild(note);

    // Runs alongside the normal submit: it never stops or delays it.
    form.addEventListener("submit", function () {
      try {
        var d = new FormData(form);
        var get = function (name) { return String(d.get(name) || "").trim(); };
        var location = get("location");
        var phone = get("phone").replace(/[\s().-]/g, "");
        if (location.indexOf("Juba") === 0 && /^0\d{9}$/.test(phone)) phone = "+211" + phone.slice(1);
        else if (/^[37]\d{8}$/.test(phone)) phone = "+256" + phone;
        var details = [
          ["Location", location],
          ["Treatment", get("treatment_interest")],
          ["Preferred date", get("appointment_date")],
          ["Preferred time", get("appointment_time")],
          ["Message", get("message")]
        ].filter(function (x) { return x[1]; }).map(function (x) { return x[0] + ": " + x[1]; });

        fetch(URL, {
          method: "POST",
          keepalive: true, // finishes even though the page moves on
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            name: get("name"),
            phone: phone,
            email: get("email"),
            branch: location,
            message: details.join("\n").slice(0, 2000),
            consent: true
          })
        }).catch(function () {});
      } catch (e) {}
    });
  });
})();
</script>
</body>
</html>
