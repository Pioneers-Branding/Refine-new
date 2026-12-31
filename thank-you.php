<?php
$metaTitle = "Thank You | Refine Skin & Body Clinic";
$metaDescription = "We have received your message. Our team will get back to you shortly.";
$canonicalUrl = "https://refineskinandbody.com/thank-you";
$pageCategory = "Thank You";
$pageTitle = "Thank <i class='text-brand font-light'>You.</i>";
$pageDescription = "We have received your message. Our team will get back to you shortly.";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-24 pb-20 bg-surface-warm min-h-[calc(100vh-100px)] flex items-center justify-center relative overflow-hidden">
    <!-- Background decorative elements -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand/5 rounded-full blur-[80px] -translate-y-1/2 translate-x-1/2 transform translateZ(0)"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-accent/5 rounded-full blur-[60px] translate-y-1/2 -translate-x-1/2 transform translateZ(0)"></div>

    <div class="w-full max-w-[800px] mx-auto px-6 lg:px-10 text-center relative z-10">
        <div class="glass-panel p-10 md:p-16 rounded-[40px] bg-white shadow-xl border border-brand/5 relative overflow-hidden">
            <!-- Decorative Elements inside card -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-brand/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-accent/5 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="relative z-10 flex flex-col items-center">
                <div class="w-20 h-20 bg-brand/5 border border-brand/10 text-brand rounded-full flex items-center justify-center mb-8 shadow-sm">
                    <i class="fas fa-check text-3xl"></i>
                </div>
                
                <h1 class="font-display text-3xl md:text-5xl text-brand-deeper mb-6 leading-tight">
                    Your Request has been Received
                </h1>
                
                <p class="font-body text-brand-muted font-light leading-relaxed text-lg mb-10 max-w-[600px] mx-auto">
                    Thank you for reaching out to Refine Skin & Body Clinic. A member of our team will review your inquiry and contact you shortly. In the meantime, feel free to explore our services or read our latest updates.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-5 justify-center w-full max-w-[450px]">
                    <a href="/" class="btn-magnetic w-full magnetic-target block text-center">
                        <span>Return Home</span>
                    </a>
                    <a href="services" class="w-full text-center px-8 py-4 rounded-full border border-brand/20 text-brand font-semibold text-sm uppercase tracking-wide hover:bg-brand/5 transition-colors flex items-center justify-center bg-white">
                        Explore Services
                    </a>
                </div>
            </div>
        </div>
    </div>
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
