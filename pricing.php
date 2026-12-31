<?php
$pageCategory = "Investment";
$pageTitle = "Transparent <i class='text-brand font-light'>Pricing.</i>";
$pageDescription = "Explore our premium treatment packages and pricing structures. We believe in transparent, upfront investments in your aesthetic journey.";
?>
<?php $canonicalUrl = "https://refineskinandbody.com/pricing";
include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">
    <!-- Reusable Hero -->
    <?php include 'includes/page-hero.php'; ?>

    <!-- ============================================
         SIGNATURE BUNDLES (Featured Pricing)
         ============================================ -->
    <section class="py-16 lg:py-24 bg-brand-deeper relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://refineskinandbody.com/images/refine_skin_and_body_clinic_welcome-to1.webp')] bg-cover bg-center opacity-5 mix-blend-overlay"></div>
        <div class="max-w-[1600px] mx-auto px-6 lg:px-10 relative z-10 gs-reveal-text">
            
            <div class="text-center mb-16">
                <span class="inline-block text-accent font-body text-xs tracking-[0.25em] uppercase mb-4 font-semibold">Maximum ROI</span>
                <h2 class="text-section font-display text-white">Signature <i class="text-accent font-light">Bundles.</i></h2>
                <p class="text-white/70 font-body text-sm mt-4 font-light max-w-2xl mx-auto">Curated treatment combinations designed to deliver comprehensive results at an exceptional value.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 gs-stagger-bento">
                <!-- Bundle 1 -->
                <div class="glass-panel-dark p-8 md:p-10 rounded-[40px] text-white border border-white/10 hover:border-accent transition-colors">
                    <h3 class="font-display text-2xl mb-2">The Bridal Glow</h3>
                    <p class="text-xs text-white/50 font-light mb-6">Perfect 3 months prior to the big day.</p>
                    <div class="font-display text-3xl text-accent mb-8">1.2M UGX<span class="text-xs text-white/50 font-body line-through ml-3">1.5M UGX</span></div>
                    <ul class="text-sm font-body space-y-3 mb-8">
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> 3x HydraFacial MD Sessions</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> 1x Inner Beauty IV Drip</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> Medical-grade Skincare Kit</li>
                    </ul>
                    <a href="book-appointment" class="btn-magnetic w-full bg-white text-brand-deeper text-sm">Book Bundle</a>
                </div>

                <!-- Bundle 2 -->
                <div class="glass-panel-dark p-8 md:p-10 rounded-[40px] text-white border border-accent bg-accent/5 transform lg:-translate-y-4 shadow-2xl relative">
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-accent text-brand-deeper text-[10px] font-bold uppercase tracking-widest px-4 py-1 rounded-full">Most Popular</div>
                    <h3 class="font-display text-2xl mb-2">Liquid Facelift</h3>
                    <p class="text-xs text-white/50 font-light mb-6">Complete non-surgical rejuvenation.</p>
                    <div class="font-display text-3xl text-accent mb-8">Bespoke<span class="text-xs text-white/50 font-body block mt-1">Custom quote upon consultation</span></div>
                    <ul class="text-sm font-body space-y-3 mb-8">
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> Strategic Botox&reg; Placement</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> Multi-syringe Dermal Filler</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> Complimentary Review Session</li>
                    </ul>
                    <a href="book-appointment" class="btn-magnetic w-full bg-accent text-brand-deeper text-sm border-none">Consultation Required</a>
                </div>

                <!-- Bundle 3 -->
                <div class="glass-panel-dark p-8 md:p-10 rounded-[40px] text-white border border-white/10 hover:border-accent transition-colors">
                    <h3 class="font-display text-2xl mb-2">Acne Bootcamp</h3>
                    <p class="text-xs text-white/50 font-light mb-6">6-month intensive clearing protocol.</p>
                    <div class="font-display text-3xl text-accent mb-8">2.5M UGX<span class="text-xs text-white/50 font-body line-through ml-3">3.2M UGX</span></div>
                    <ul class="text-sm font-body space-y-3 mb-8">
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> 6x Advanced Chemical Peels</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> Laser Bacteria Reduction</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> Full ZO® Skin Health Regimen</li>
                    </ul>
                    <a href="book-appointment" class="btn-magnetic w-full bg-white text-brand-deeper text-sm">Book Bundle</a>
                </div>
            </div>

        </div>
    </section>

    <!-- ============================================
         A LA CARTE PRICING TABLES
         ============================================ -->
    <section class="py-16 lg:py-24 bg-white">
        <div class="max-w-[1200px] mx-auto px-6 lg:px-10 gs-reveal-text">
            
            <div class="text-center mb-16">
                <h2 class="text-section font-display text-brand-deeper mb-4">A La Carte <i class="text-accent font-light">Services</i></h2>
                <p class="text-brand-muted font-body text-sm font-light">Please note: Prices are indicative and may vary based on individual consultation and specific product requirements. All prices are in UGX unless otherwise stated.</p>
            </div>

            <!-- Cosmetic Derm Category -->
            <div class="mb-16">
                <h3 class="font-display text-2xl text-brand-deeper border-b border-brand/10 pb-4 mb-6 flex items-center gap-3"><i class="fas fa-magic text-accent"></i> Cosmetic Dermatology</h3>
                <div class="bg-surface-warm rounded-3xl overflow-hidden shadow-sm border border-brand/5">
                    <div class="flex justify-between items-center p-6 border-b border-brand/5 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">HydraFacial Signature</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Deep cleanse, extract, and hydrate.</p>
                        </div>
                        <div class="font-display text-xl text-accent">From 350K</div>
                    </div>
                    <div class="flex justify-between items-center p-6 border-b border-brand/5 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Chemical Peel (Advanced)</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Targets pigmentation and texture.</p>
                        </div>
                        <div class="font-display text-xl text-accent">From 400K</div>
                    </div>
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Dermapen® 4 Microneedling</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Automated collagen induction & meso-infusion for scars and rejuvenation.</p>
                        </div>
                        <div class="font-display text-xl text-accent">From 800K</div>
                    </div>
                </div>
            </div>

            <!-- Anti Aging Category -->
            <div class="mb-16">
                <h3 class="font-display text-2xl text-brand-deeper border-b border-brand/10 pb-4 mb-6 flex items-center gap-3"><i class="fas fa-hourglass-half text-accent"></i> Anti-Aging Treatments</h3>
                <div class="bg-surface-warm rounded-3xl overflow-hidden shadow-sm border border-brand/5">
                    <div class="flex justify-between items-center p-6 border-b border-brand/5 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Botox® (per unit)</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Wrinkle reduction and prevention.</p>
                        </div>
                        <div class="font-display text-xl text-brand-deeper">Consultation</div>
                    </div>
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Dermal Fillers (per syringe)</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Volume restoration and contouring.</p>
                        </div>
                        <div class="font-display text-xl text-brand-deeper">Consultation</div>
                    </div>
                </div>
            </div>

            <!-- IV Lounge Category -->
            <div class="mb-16">
                <h3 class="font-display text-2xl text-brand-deeper border-b border-brand/10 pb-4 mb-6 flex items-center gap-3"><i class="fas fa-leaf text-accent"></i> IV Therapy Lounge</h3>
                <div class="bg-surface-warm rounded-3xl overflow-hidden shadow-sm border border-brand/5">
                    <div class="flex justify-between items-center p-6 border-b border-brand/5 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Myers Magic Drip</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Immune boost and energy recovery.</p>
                        </div>
                        <div class="font-display text-xl text-accent">250K</div>
                    </div>
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Inner Beauty / Glutathione</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Skin brightening and detox.</p>
                        </div>
                        <div class="font-display text-xl text-accent">300K</div>
                    </div>
                </div>
            </div>

            <!-- Body Contouring & Muscle Sculpting Category -->
            <div class="mb-16">
                <h3 class="font-display text-2xl text-brand-deeper border-b border-brand/10 pb-4 mb-6 flex items-center gap-3"><i class="fas fa-running text-accent"></i> Body Contouring &amp; Muscle Sculpting</h3>
                <div class="bg-surface-warm rounded-3xl overflow-hidden shadow-sm border border-brand/5">
                    <div class="flex justify-between items-center p-6 border-b border-brand/5 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Wonder® Axon Body Contouring</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">60,000 supramaximal contractions &amp; synchronized RF across 6 muscle groups in 25 mins.</p>
                        </div>
                        <div class="font-display text-xl text-accent">From 450K / Session</div>
                    </div>
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Wonder® Axon 6-Session Sculpt Package</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Comprehensive radical toning, core rehabilitation &amp; glute lifting protocol.</p>
                        </div>
                        <div class="font-display text-xl text-brand-deeper">Package Discount</div>
                    </div>
                </div>
            </div>

            <!-- Medical Weight Loss Category -->
            <div class="mb-16">
                <h3 class="font-display text-2xl text-brand-deeper border-b border-brand/10 pb-4 mb-6 flex items-center gap-3"><i class="fas fa-weight text-accent"></i> Medical Weight Loss</h3>
                <div class="bg-surface-warm rounded-3xl overflow-hidden shadow-sm border border-brand/5">
                    <div class="flex justify-between items-center p-6 border-b border-brand/5 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Allurion® Gastric Balloon Programme</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Swallowable balloon, connected scale, watch, app & 6-month clinical nutrition coaching.</p>
                        </div>
                        <div class="font-display text-xl text-brand-deeper">Consultation</div>
                    </div>
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Semaglutide / Ozempic® Program</h4>
                            <p class="text-xs text-brand-muted mt-1 font-light">Physician-managed GLP-1 weight loss therapy and metabolic support.</p>
                        </div>
                        <div class="font-display text-xl text-brand-deeper">Consultation</div>
                    </div>
                </div>
            </div>

            <!-- Medical Cosmeceuticals & Skincare Dispensary Category -->
            <div class="mb-16">
                <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-brand/10 pb-4 mb-6 gap-4">
                    <h3 class="font-display text-2xl text-brand-deeper flex items-center gap-3">
                        <i class="fas fa-prescription-bottle-alt text-accent"></i> Medical Cosmeceuticals &amp; Skincare Dispensary
                    </h3>
                    <a href="/skincare-products" class="inline-flex items-center gap-2 text-accent font-heading text-sm font-semibold hover:underline">
                        <span>View All 33+ Dispensary Products</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
                <div class="bg-surface-warm rounded-3xl overflow-hidden shadow-sm border border-brand/5 divide-y divide-brand/5">
                    <!-- Item 1 -->
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-accent/15 text-accent text-[10px] font-mono font-bold uppercase tracking-wider">Sun Defense</span>
                                <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Fixderma® Shadow SPF 50+ Gel (75g Tube)</h4>
                            </div>
                            <p class="text-xs text-brand-muted font-light">Doctor-recommended broad-spectrum sunscreen gel for oily &amp; acne-prone skin. Leaves zero white cast on African skin.</p>
                        </div>
                    </div>
                    <!-- Item 2 -->
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-accent/15 text-accent text-[10px] font-mono font-bold uppercase tracking-wider">Melasma &amp; PIH</span>
                                <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Fixderma® Skarfix-TX Melasma Cream (15g Tube)</h4>
                            </div>
                            <p class="text-xs text-brand-muted font-light">Tranexamic Acid + Kojic Acid Dipalmitate tyrosinase inhibitor for stubborn epidermal discoloration and post-peel care.</p>
                        </div>
                    </div>
                    <!-- Item 3 -->
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-accent/15 text-accent text-[10px] font-mono font-bold uppercase tracking-wider">Acanthosis Nigricans</span>
                                <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Fixderma® Nigrifix Cream (50g Tube)</h4>
                            </div>
                            <p class="text-xs text-brand-muted font-light">Retinol, Lactic Acid &amp; Urea therapy for dark, thickened skin folds on the neck, underarms, and joints.</p>
                        </div>
                    </div>
                    <!-- Item 4 -->
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-accent/15 text-accent text-[10px] font-mono font-bold uppercase tracking-wider">Acne Pharmacotherapy</span>
                                <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Fixderma® Salyzap Anti-Acne Solutions</h4>
                            </div>
                            <p class="text-xs text-brand-muted font-light">Salicylic Acid, Azelaic Acid &amp; Nicotinamide regimens for facial breakouts, cleansers, and 360° body acne sprays.</p>
                        </div>
                    </div>
                    <!-- Item 5 -->
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-accent/15 text-accent text-[10px] font-mono font-bold uppercase tracking-wider">Scar &amp; Keloid Remodeling</span>
                                <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Fixderma® Scar &amp; Kelocepa Silicone Gels</h4>
                            </div>
                            <p class="text-xs text-brand-muted font-light">Clinically proven formulas for atrophic acne pits, surgical scars, and medical silicone keloid prevention.</p>
                        </div>
                    </div>
                    <!-- Item 6 -->
                    <div class="flex justify-between items-center p-6 hover:bg-white transition-colors cursor-pointer group">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-accent/15 text-accent text-[10px] font-mono font-bold uppercase tracking-wider">Vitiligo &amp; Barrier Care</span>
                                <h4 class="font-heading font-semibold text-brand-deeper group-hover:text-accent transition-colors">Fixderma® Vitipause &amp; Foobetik Clinical Formulations</h4>
                            </div>
                            <p class="text-xs text-brand-muted font-light">Targeted repigmentation therapy for vitiligo macules, plus L-Arginine + Urea diabetic xerosis repair.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ============================================
         FINANCING & MEMBERSHIP CTA
         ============================================ -->
    <section class="py-16 lg:py-24 bg-surface-warm border-t border-brand/5">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10">
            <div class="grid lg:grid-cols-2 gap-8 gs-stagger-bento">
                
                <!-- Membership -->
                <div class="glass-panel p-10 rounded-[32px] bg-white text-center border border-accent/20">
                    <i class="fas fa-crown text-4xl text-accent mb-6"></i>
                    <h3 class="font-display text-3xl text-brand-deeper mb-4">Refine Membership</h3>
                    <p class="text-brand-muted font-body text-sm font-light leading-relaxed mb-8 max-w-sm mx-auto">
                        Join our exclusive loyalty program to unlock up to 15% off a la carte pricing, complimentary treatments, and priority booking.
                    </p>
                    <a href="membership" class="btn-magnetic btn-outline text-sm w-full md:w-auto px-8">View Tiers & Benefits</a>
                </div>

                <!-- Financing -->
                <div class="glass-panel p-10 rounded-[32px] bg-white text-center border border-brand/5">
                    <i class="fas fa-credit-card text-4xl text-brand/30 mb-6"></i>
                    <h3 class="font-display text-3xl text-brand-deeper mb-4">Flexible Payment Plans</h3>
                    <p class="text-brand-muted font-body text-sm font-light leading-relaxed mb-8 max-w-sm mx-auto">
                        Aesthetic care should be accessible. We offer flexible, in-house financing options for larger treatment packages.
                    </p>
                    <a href="contact" class="btn-magnetic btn-outline border-brand/20 text-brand text-sm w-full md:w-auto px-8 hover:bg-brand hover:text-white">Inquire About Financing</a>
                </div>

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
