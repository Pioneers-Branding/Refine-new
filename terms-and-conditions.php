<?php
$pageCategory = "Legal";
$pageTitle = "Terms & <i class='text-brand font-light'>Conditions.</i>";
$pageDescription = "Please read these terms carefully before booking a treatment or using our website.";
$metaTitle = "Terms & Conditions | Refine Skin & Body Clinic";
$metaDescription = "Read the terms and conditions governing appointment bookings, cancellation policies, privacy terms, and website use at Refine Skin & Body Clinic.";
$canonicalUrl = "https://refineskinandbody.com/terms-and-conditions";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">
    <!-- Reusable Hero -->
    <?php include 'includes/page-hero.php'; ?>

    <section class="py-16 lg:py-24 bg-surface-warm">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10">
            <div class="grid lg:grid-cols-12 gap-12">
                
                <!-- Legal Sidebar Navigation -->
                <div class="lg:col-span-3">
                    <div class="sticky top-32 glass-panel p-6 rounded-3xl bg-white border border-brand/5 shadow-sm">
                        <h4 class="font-heading font-semibold text-brand-deeper uppercase tracking-widest text-xs mb-4">Legal Directory</h4>
                        <ul class="space-y-2">
                            <li><a href="privacy-policy" class="block px-4 py-2 rounded-lg hover:bg-brand/5 text-brand-muted hover:text-brand transition-colors text-sm font-light">Privacy Policy</a></li>
                            <li><a href="terms-and-conditions" class="block px-4 py-2 rounded-lg bg-brand/5 text-brand font-semibold text-sm">Terms & Conditions</a></li>
                            <li><a href="cookie-policy" class="block px-4 py-2 rounded-lg hover:bg-brand/5 text-brand-muted hover:text-brand transition-colors text-sm font-light">Cookie Policy</a></li>
                            <li class="pt-4 mt-4 border-t border-brand/10"><a href="contact" class="block px-4 py-2 text-accent hover:text-brand font-semibold transition-colors text-sm">Contact Clinic Admin <i class="fas fa-arrow-right ml-1"></i></a></li>
                        </ul>
                    </div>
                </div>

                <!-- Content -->
                <div class="lg:col-span-9 glass-panel p-8 md:p-12 lg:p-16 rounded-[40px] bg-white shadow-xl border border-brand/5">
                    <div class="max-w-[800px] font-body text-brand-muted font-light leading-relaxed space-y-8">
                        
                        <p class="text-xs uppercase tracking-widest font-semibold text-brand-deeper"><strong>Last Updated:</strong> January 2026</p>

                        <h3 class="font-display text-2xl text-brand-deeper mt-12 mb-4">1. Agreement to Terms</h3>
                        <p>By accessing our website or booking a consultation at Refine Skin & Body Clinic, you agree to be bound by these Terms and Conditions. If you do not agree with any part of these terms, you are prohibited from using this site or our services. These terms constitute a legally binding agreement between you and Refine Skin & Body Clinic.</p>

                        <h3 class="font-display text-2xl text-brand-deeper mt-12 mb-4">2. Medical Disclaimer</h3>
                        <p>The information provided on this website, including text, graphics, images, and other material, is for educational and informational purposes only. It does not constitute medical advice, diagnosis, or treatment. A formal consultation with our board-certified specialists is required before any aesthetic or medical treatment can commence.</p>
                        <p>Never disregard professional medical advice or delay in seeking it because of something you have read on this website.</p>

                        <h3 class="font-display text-2xl text-brand-deeper mt-12 mb-4">3. Appointments, Deposits, and Cancellations</h3>
                        <p>We respect the time of our specialists and our clients. To secure an appointment, a nominal deposit may be required, which is fully redeemable against your treatment cost.</p>
                        <ul class="list-disc pl-6 space-y-2">
                            <li>We require a minimum of 24 hours' notice to cancel or reschedule an appointment.</li>
                            <li>Failure to provide sufficient notice or a "no-show" will result in a cancellation fee or forfeiture of your deposit.</li>
                            <li>Late arrivals may result in a shortened treatment time to avoid inconveniencing the next patient, but the full treatment fee will apply.</li>
                        </ul>

                        <h3 class="font-display text-2xl text-brand-deeper mt-12 mb-4">4. Treatment Outcomes</h3>
                        <p>The actual cost will totally depend on your diagnosis, the severity of your condition, the amount and length of time required and your ultimate goals. The first step will be a consultation to define the treatment plan and then a cost can be accurately shared.</p>

                        <h3 class="font-display text-2xl text-brand-deeper mt-12 mb-4">5. Pricing & Payments</h3>
                        <p>All prices quoted on the website are indicative and subject to change without notice. The final cost of your treatment plan will be confirmed during your formal consultation. Payment is due in full at the time of service unless a financing plan has been pre-approved.</p>
                        
                    </div>
                </div>

            </div>
        </div>
    </section>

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
