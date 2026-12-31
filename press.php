<?php
$pageCategory = "Media & PR";
$pageTitle = "Press & <i class='text-brand font-light'>Media.</i>";
$pageDescription = "Refine Skin & Body Clinic in the news. Explore our features, awards, and downloadable press kits.";
$metaTitle = "Press & Media Coverage | Refine Skin & Body Clinic";
$metaDescription = "Explore media coverage, news features, awards, press releases, and downloadable press resources for Refine Skin & Body Clinic.";
$canonicalUrl = "https://refineskinandbody.com/press";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">
    <!-- Reusable Hero -->
    <?php include 'includes/page-hero.php'; ?>

    <!-- ============================================
         MEDIA MENTIONS (As Seen In)
         ============================================ -->
    <section class="py-16 lg:py-24 bg-white border-b border-brand/5">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10">
            <h4 class="text-center font-heading font-semibold text-brand/30 uppercase tracking-[0.2em] text-xs mb-8">As Featured In</h4>
            <div class="flex flex-wrap justify-center items-center gap-12 md:gap-20 opacity-40 grayscale">
                <!-- Using text placeholders as logos for dummy purposes -->
                <h2 class="text-section font-display font-bold">VOGUE</h2>
                <h2 class="text-section font-display font-bold italic">Forbes</h2>
                <h2 class="text-section font-display font-bold tracking-widest">ELLE</h2>
                <h2 class="text-section font-display font-bold uppercase">Health & Beauty</h2>
                <h2 class="text-section font-display font-bold">GQ</h2>
            </div>
        </div>
    </section>

    <!-- ============================================
         FEATURES & PRESS KIT
         ============================================ -->
    <section class="py-16 lg:py-24 bg-surface-warm">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10">
            
            <div class="grid lg:grid-cols-2 gap-16 items-start">
                
                <!-- Articles Grid -->
                <div class="gs-reveal-text">
                    <h3 class="font-display text-3xl text-brand-deeper mb-8">Recent Features</h3>
                    
                    <div class="space-y-6">
                        <!-- Article 1 -->
                        <div class="glass-panel p-8 rounded-3xl group hover:bg-white transition-colors cursor-pointer border border-brand/5 shadow-sm">
                            <span class="text-xs text-brand-muted font-bold tracking-widest uppercase mb-3 block">Vogue Africa • March 2025</span>
                            <h4 class="font-heading font-semibold text-brand-deeper text-xl mb-3 group-hover:text-accent transition-colors">The Rise of Luxury Aesthetics in Kampala</h4>
                            <p class="text-sm text-brand-muted font-light mb-6 line-clamp-2">Dr. Chirag discusses the evolution of non-surgical enhancements in East Africa and how Refine is leading the charge in ethical aesthetics.</p>
                            <span class="text-xs font-semibold text-accent uppercase tracking-widest">Read Full Feature <i class="fas fa-arrow-right ml-1"></i></span>
                        </div>

                        <!-- Article 2 -->
                        <div class="glass-panel p-8 rounded-3xl group hover:bg-white transition-colors cursor-pointer border border-brand/5 shadow-sm">
                            <span class="text-xs text-brand-muted font-bold tracking-widest uppercase mb-3 block">Forbes Africa • November 2024</span>
                            <h4 class="font-heading font-semibold text-brand-deeper text-xl mb-3 group-hover:text-accent transition-colors">Scaling Medical Excellence</h4>
                            <p class="text-sm text-brand-muted font-light mb-6 line-clamp-2">An inside look at the business of beauty and how Refine Skin & Body Clinic successfully expanded operations into Juba, South Sudan.</p>
                            <span class="text-xs font-semibold text-accent uppercase tracking-widest">Read Full Feature <i class="fas fa-arrow-right ml-1"></i></span>
                        </div>
                        
                        <!-- Article 3 -->
                        <div class="glass-panel p-8 rounded-3xl group hover:bg-white transition-colors cursor-pointer border border-brand/5 shadow-sm">
                            <span class="text-xs text-brand-muted font-bold tracking-widest uppercase mb-3 block">Health & Beauty Mag • Awards 2024</span>
                            <h4 class="font-heading font-semibold text-brand-deeper text-xl mb-3 group-hover:text-accent transition-colors">Best Dermatology Clinic 2024</h4>
                            <p class="text-sm text-brand-muted font-light mb-6 line-clamp-2">Refine Skin & Body Clinic takes the top spot for patient care, clinical excellence, and innovation at the annual healthcare awards.</p>
                            <span class="text-xs font-semibold text-accent uppercase tracking-widest">Read Full Feature <i class="fas fa-arrow-right ml-1"></i></span>
                        </div>
                    </div>
                </div>

                <!-- Press Kit Download -->
                <div class="sticky top-32 glass-panel-dark p-12 rounded-[40px] text-center bg-brand-deeper text-white shadow-2xl relative overflow-hidden gs-reveal-fade">
                    <div class="absolute inset-0 bg-[url('https://refineskinandbody.com/images/refine_skin_and_body_clinic_welcome-to1.webp')] bg-cover bg-center opacity-10 mix-blend-overlay"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-deeper via-transparent to-transparent"></div>
                    
                    <div class="relative z-10">
                        <i class="fas fa-bullhorn text-5xl text-accent mb-8 opacity-90"></i>
                        <h3 class="text-section font-display mb-4">Official Media Kit</h3>
                        <p class="text-sm font-light text-white/70 mb-10 leading-relaxed max-w-sm mx-auto">For press inquiries, brand guidelines, high-resolution logos, and founder biographies, please download our official press kit.</p>
                        
                        <div class="space-y-4 mb-10 text-left bg-white/5 p-6 rounded-2xl">
                            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                                <span class="text-sm font-light">Brand Guidelines</span>
                                <span class="text-xs text-accent">PDF (2MB)</span>
                            </div>
                            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                                <span class="text-sm font-light">High-Res Logos</span>
                                <span class="text-xs text-accent">ZIP (5MB)</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-light">Founder Headshots</span>
                                <span class="text-xs text-accent">ZIP (12MB)</span>
                            </div>
                        </div>

                        <a href="#" class="btn-magnetic bg-white text-brand-deeper border-none w-full magnetic-target group">
                            <span>Download Full Kit (ZIP) <i class="fas fa-download ml-2 text-brand/50 group-hover:text-brand transition-colors"></i></span>
                        </a>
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
