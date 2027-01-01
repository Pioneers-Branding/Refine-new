<?php
$metaTitle = "Patient Reviews | Refine Skin & Body Clinic";
$metaDescription = "Visited Refine Skin & Body Clinic in Kampala or Juba? Leave your feedback on our Google page, or book a consultation with our team.";

$pageCategory = "Client Voices";
$pageTitle = "Patient <i class='text-brand font-light'>Reviews.</i>";
$pageDescription = "Have you visited Refine Skin & Body Clinic? Tell us how it went on Google.";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">
    <!-- Reusable Hero -->
    <?php include 'includes/page-hero.php'; ?>

    <!-- ============================================
         GOOGLE RATING STRIP
         ============================================ -->
    <section class="py-12 bg-white border-b border-brand/5">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10">
            <div class="glass-panel p-8 rounded-[32px] bg-brand-deeper text-white border border-brand/5 shadow-xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-48 h-48 rounded-full bg-accent/10 blur-2xl pointer-events-none"></div>
                
                <div class="flex flex-col md:flex-row items-center justify-between gap-8 relative z-10">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center text-accent text-3xl">
                            <i class="fab fa-google"></i>
                        </div>
                        <div>
                            <h3 class="font-display text-2xl lg:text-3xl text-white">Google Rating Statistics</h3>
                            <p class="text-white/60 text-sm font-body font-light mt-1">Based on patient feedback across our branches in Kampala and Juba.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-8 text-center md:text-right">
                        <div class="border-r border-white/10 pr-8 hidden md:block">
                            <span class="block text-4xl font-heading font-bold text-accent">5.0</span>
                            <span class="text-xs text-white/50 uppercase tracking-widest">Average Stars</span>
                        </div>
                        <div class="border-r border-white/10 pr-8 hidden md:block">
                            <span class="block text-4xl font-heading font-bold text-white">150+</span>
                            <span class="text-xs text-white/50 uppercase tracking-widest">Verified Reviews</span>
                        </div>
                        <div>
                            <div class="flex gap-1 text-accent text-lg justify-center md:justify-end mb-2">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <span class="text-xs font-semibold text-white/80 uppercase tracking-wider">100% Satisfaction Rate</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================
         WRITE A REVIEW CTA
         ============================================ -->
    <section class="py-16 lg:py-24 bg-brand-deeper text-white relative">
        <div class="absolute inset-0 bg-accent/5 pointer-events-none"></div>
        <div class="max-w-[1000px] mx-auto px-6 text-center gs-reveal-fade relative z-10">
            <h2 class="text-section font-display mb-6">Share Your <i class="text-accent font-light">Experience.</i></h2>
            <p class="text-white/70 font-body text-lg font-light leading-relaxed max-w-2xl mx-auto mb-10">
                Have you recently completed a treatment or consultation at Refine Clinic? Your feedback helps us maintain our uncompromising standard of care, and guides others on their aesthetic journeys.
            </p>
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="https://maps.app.goo.gl/ajUH37p4J33PVfM59" target="_blank" class="btn-magnetic w-full sm:w-auto bg-accent text-brand-deeper border-none hover:bg-white hover:text-brand-deeper">
                    <span>Leave a Google Review</span>
                </a>
                <a href="book-appointment" class="btn-magnetic w-full sm:w-auto btn-outline border-white/20 text-white hover:bg-white hover:text-brand-deeper">
                    <span>Book Consultation</span>
                </a>
            </div>
        </div>
    </section>


    <?php include 'includes/appointment-form.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>
<script src="https://brandingpioneers.in/site-capture.js" data-token="cmwmlsqxv001kojgqyt69led0" data-forms="direct" data-cc="256" async></script><!-- bp-site-capture -->
<!-- Version 2. Replaces the first Adfix Growth snippet: remove the old one before adding this.
     Sends a copy of each booking to Adfix Growth. The current form and CRM stay as they are. -->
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
        var fields = Array.prototype.filter.call(form.elements, function (el) {
          return el.name && !/^(hidden|submit|button|reset|file|checkbox|radio)$/.test(el.type) && String(el.value).trim();
        });
        // Fields are matched by part of their name, so "name" and "first_name" + "last_name" both work.
        var get = function (pattern) {
          return fields.filter(function (el) { return pattern.test(el.name); })
            .map(function (el) { return el.value.trim(); }).join(" ");
        };
        var location = get(/location|branch|clinic/i);
        var phone = get(/phone|mobile|^tel|whatsapp/i).replace(/[\s().-]/g, "");
        if (/juba/i.test(location) && /^0\d{9}$/.test(phone)) phone = "+211" + phone.slice(1);
        else if (/juba/i.test(location) && /^9\d{8}$/.test(phone)) phone = "+211" + phone;
        else if (/^[37]\d{8}$/.test(phone)) phone = "+256" + phone;
        var details = [
          ["Location", location],
          ["Treatment", get(/treatment|interest|service/i)],
          ["Preferred date", get(/date/i)],
          ["Preferred time", get(/time/i)],
          ["Message", get(/message|concern|comment/i)]
        ].filter(function (x) { return x[1]; }).map(function (x) { return x[0] + ": " + x[1]; });

        fetch(URL, {
          method: "POST",
          keepalive: true, // finishes even though the page moves on
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            name: get(/name|first|last/i),
            phone: phone,
            email: get(/mail/i),
            branch: /forest|lugogo/i.test(location) ? "Lugogo (Forest Mall)"
              : /kabalagala/i.test(location) ? "Kabalagala"
              : /bukoto/i.test(location) ? "Bukoto" : "",
            message: details.join("\n").slice(0, 2000),
            consent: true
          })
        }).then(function (r) {
          if (!r.ok) r.json().then(function (o) { console.warn("Growth copy not saved: " + o.error); });
        }).catch(function (e) { console.warn("Growth copy not sent: " + e.message); });
      } catch (e) { console.warn("Growth copy not sent: " + e.message); }
    });
  });
})();
</script>
</body>
</html>
