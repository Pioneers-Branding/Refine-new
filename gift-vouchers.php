<?php
$metaTitle = "Gift Vouchers | Refine Skin & Body Clinic";
$metaDescription = "Give the gift of radiant skin and ultimate relaxation. Our luxury gift vouchers are the perfect present for any special occasion.";
$canonicalUrl = "https://refineskinandbody.com/gift-vouchers";
$pageCategory = "The Perfect Gift";
$pageTitle = "Gift <i class='text-brand font-light'>Vouchers.</i>";
$pageDescription = "Give the gift of radiant skin and ultimate relaxation. Our luxury gift vouchers are the perfect present for any special occasion.";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">
    <!-- Reusable Hero -->
    <?php include 'includes/page-hero.php'; ?>

    <!-- ============================================
         VOUCHER PURCHASE FORM
         ============================================ -->
    <section class="py-16 lg:py-24 bg-surface-warm">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                
                <!-- Voucher Preview -->
                <div class="relative w-full aspect-[1.6/1] rounded-[40px] overflow-hidden shadow-2xl gs-reveal-img-group sticky top-32">
                    <img src="https://refineskinandbody.com/images/refine_skin_and_body_clinic_welcome-to1.webp" alt="Luxury Voucher" class="absolute inset-0 w-full h-full object-cover gs-reveal-img filter grayscale brightness-50" loading="lazy">
                    <div class="absolute inset-0 border-[8px] border-accent/20 rounded-[40px] pointer-events-none"></div>
                    <div class="absolute inset-0 flex flex-col justify-between p-8 md:p-12 z-10">
                        <div class="flex justify-between items-start">
                            <img src="https://refineskinandbody.com/images/refine-logo.webp" alt="Refine Logo" class="h-10 invert brightness-0 filter-none">
                            <span class="text-accent font-heading font-semibold uppercase tracking-widest text-xs">Gift Certificate</span>
                        </div>
                        <div>
                            <p class="text-white/60 font-body text-xs mb-1">Presented to</p>
                            <h3 class="text-section font-display text-white">[Recipient Name]</h3>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="glass-panel p-8 md:p-12 rounded-[40px] gs-reveal-fade bg-white border border-brand/5 shadow-xl">
                    <h3 class="font-display text-3xl text-brand-deeper mb-8">Customize Your Gift</h3>
                    
                    <form accept-charset='UTF-8' action='https://app.formester.com/forms/9f739eec-3fbd-49bf-a7a9-ebf490069756/submissions' method='POST' class="space-y-8">
                        
                        <div>
                            <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-3">Voucher Value (UGX)</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="value" value="100000" class="peer sr-only" checked>
                                    <div class="border border-brand/20 rounded-xl p-4 text-center text-sm font-semibold text-brand-muted peer-checked:bg-brand peer-checked:text-white peer-checked:border-brand transition-colors shadow-sm">100K</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="value" value="250000" class="peer sr-only">
                                    <div class="border border-brand/20 rounded-xl p-4 text-center text-sm font-semibold text-brand-muted peer-checked:bg-brand peer-checked:text-white peer-checked:border-brand transition-colors shadow-sm">250K</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="value" value="500000" class="peer sr-only">
                                    <div class="border border-brand/20 rounded-xl p-4 text-center text-sm font-semibold text-brand-muted peer-checked:bg-brand peer-checked:text-white peer-checked:border-brand transition-colors shadow-sm">500K</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="value" value="custom" class="peer sr-only">
                                    <div class="border border-brand/20 rounded-xl p-4 text-center text-sm font-semibold text-brand-muted peer-checked:bg-brand peer-checked:text-white peer-checked:border-brand transition-colors shadow-sm">Custom</div>
                                </label>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Recipient's Name</label>
                                <input type="text" name="name" class="w-full bg-surface-warm border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent" required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Recipient's Email</label>
                                <input type="email" name="email" class="w-full bg-surface-warm border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent" placeholder="(Optional)">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Personal Message (Optional)</label>
                            <textarea rows="3" name="message" class="w-full bg-surface-warm border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent"></textarea>
                        </div>

                        <div class="border-t border-brand/10 pt-8">
                            <button type="submit" class="btn-magnetic w-full magnetic-target">
                                <span>Proceed to Payment</span>
                            </button>
                        </div>
                        
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================
         THE UNBOXING EXPERIENCE
         ============================================ -->
    <section class="py-16 lg:py-24 bg-white border-b border-brand/5">
        <div class="max-w-[1600px] mx-auto px-6 lg:px-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 gs-reveal-text lg:pr-12">
                    <h2 class="text-section font-display text-brand-deeper mb-6">The <i class="text-accent font-light">Unboxing</i> Experience.</h2>
                    <p class="text-brand-muted font-body text-lg font-light leading-relaxed mb-6">
                        For physical vouchers, the experience begins the moment they receive it. Our gift certificates are presented in a luxurious, matte black envelope sealed with the Refine crest in gold wax.
                    </p>
                    <p class="text-brand-muted font-body text-lg font-light leading-relaxed mb-8">
                        Inside, nestled in premium cardstock, lies the key to their aesthetic journey. Physical vouchers can be collected in-clinic or delivered via premium courier service within Kampala and Juba.
                    </p>
                    <ul class="space-y-3 font-body text-brand-deeper text-sm font-semibold">
                        <li class="flex items-center gap-3"><i class="fas fa-check text-accent"></i> E-vouchers delivered instantly</li>
                        <li class="flex items-center gap-3"><i class="fas fa-check text-accent"></i> Physical vouchers available for collection</li>
                        <li class="flex items-center gap-3"><i class="fas fa-check text-accent"></i> Valid for 12 months from purchase</li>
                    </ul>
                </div>
                <div class="order-1 lg:order-2 relative aspect-[4/3] rounded-[40px] overflow-hidden shadow-xl gs-reveal-img-group">
                    <img src="/assets/imagesfromsite/bg-02.webp" alt="Luxury Unboxing" class="w-full h-full object-cover gs-reveal-img filter grayscale-[0.3]" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         CORPORATE GIFTING
         ============================================ -->
    <section class="py-16 lg:py-24 bg-brand-deeper text-white relative">
        <div class="max-w-[1200px] mx-auto px-6 lg:px-10 text-center gs-reveal-fade">
            <i class="fas fa-building text-4xl text-accent mb-6 opacity-80"></i>
            <h3 class="text-section font-display mb-6">Corporate <i class="text-accent font-light">Gifting</i></h3>
            <p class="text-sm font-light text-white/70 mb-10 max-w-2xl mx-auto leading-relaxed">
                Reward your top performers, executives, or valued clients with the ultimate gift of self-care. We offer specialized corporate packages and bulk voucher discounts for businesses looking to provide an unforgettable wellness experience.
            </p>
            <a href="mailto:info@refineskinandbody.com?subject=Corporate Gifting Inquiry" class="btn-magnetic bg-white text-brand-deeper border-none magnetic-target">
                <span>Inquire About Corporate Rates</span>
            </a>
        </div>
    </section>

<?php include 'includes/locations-selector.php'; ?>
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
