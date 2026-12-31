<?php
$pageCategory = "Schedule Your Visit";
$pageTitle = "Book an <i class='text-brand font-light'>Appointment.</i>";
$pageDescription = "Take the first step towards your aesthetic transformation. Please select your preferred treatment, branch, and time below.";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">
    <!-- Reusable Hero -->
    <?php include 'includes/page-hero.php'; ?>

    <!-- ============================================
         WHAT TO EXPECT (Timeline)
         ============================================ -->
    <section class="py-16 lg:py-24 bg-surface-warm border-b border-brand/5">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10">
            <h3 class="font-display text-3xl text-brand-deeper text-center mb-12 gs-reveal-text">Your Journey <i class="text-accent font-light">With Us</i></h3>
            
            <div class="grid md:grid-cols-3 gap-8 relative gs-stagger-bento">
                <!-- Connecting Line (Desktop Only) -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-[1px] bg-brand/10 -translate-y-1/2 z-0"></div>
                
                <!-- Step 1 -->
                <div class="glass-panel p-8 rounded-3xl text-center relative z-10 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-12 h-12 mx-auto bg-brand text-white rounded-full flex items-center justify-center font-display text-xl mb-6 shadow-lg shadow-brand/20">1</div>
                    <h4 class="font-heading font-semibold text-brand-deeper text-lg mb-2">The Consultation</h4>
                    <p class="text-sm text-brand-muted font-light leading-relaxed">We listen to your concerns, analyze your skin architecture, and discuss your aesthetic goals.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="glass-panel p-8 rounded-3xl text-center relative z-10 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-12 h-12 mx-auto bg-brand text-white rounded-full flex items-center justify-center font-display text-xl mb-6 shadow-lg shadow-brand/20">2</div>
                    <h4 class="font-heading font-semibold text-brand-deeper text-lg mb-2">The Procedure</h4>
                    <p class="text-sm text-brand-muted font-light leading-relaxed">Relax in our state-of-the-art suites as our board-certified experts execute your bespoke treatment plan.</p>
                </div>
                
                <!-- Step 3 -->
                <div class="glass-panel p-8 rounded-3xl text-center relative z-10 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-12 h-12 mx-auto bg-brand text-white rounded-full flex items-center justify-center font-display text-xl mb-6 shadow-lg shadow-brand/20">3</div>
                    <h4 class="font-heading font-semibold text-brand-deeper text-lg mb-2">The Reveal & Care</h4>
                    <p class="text-sm text-brand-muted font-light leading-relaxed">Experience your transformation and receive a detailed, personalized aftercare regimen.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         BOOKING FORM & CHECKLIST
         ============================================ -->
    <section class="py-16 lg:py-24 bg-white relative">
        <div class="max-w-[1600px] mx-auto px-6 lg:px-10">
            <div class="grid lg:grid-cols-12 gap-16">
                
                <!-- The Form (Col 8) -->
                <div class="lg:col-span-8">
                    <div class="glass-panel p-8 md:p-12 rounded-[40px] bg-surface-warm shadow-xl gs-reveal-fade border border-brand/5">
                        
                        <form accept-charset='UTF-8' action='https://app.formester.com/forms/9f739eec-3fbd-49bf-a7a9-ebf490069756/submissions' method='POST' class="space-y-10">
                            
                            <!-- Section 1: Patient Details -->
                            <div>
                                <h3 class="font-display text-2xl text-brand-deeper border-b border-brand/10 pb-4 mb-6 flex items-center gap-3"><i class="fas fa-user-circle text-accent"></i> Your Details</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">First Name</label>
                                        <input type="text" name="first_name" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent transition-colors" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Last Name</label>
                                        <input type="text" name="last_name" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent transition-colors" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Phone Number</label>
                                        <input type="tel" name="phone" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent transition-colors" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Email Address</label>
                                        <input type="email" name="email" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent transition-colors" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Appointment Details -->
                            <div>
                                <h3 class="font-display text-2xl text-brand-deeper border-b border-brand/10 pb-4 mb-6 flex items-center gap-3"><i class="far fa-calendar-alt text-accent"></i> Appointment Details</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    
                                    <!-- Branch Selector -->
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Select Clinic Branch</label>
                                        <div class="relative">
                                            <select name="location" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent appearance-none transition-colors cursor-pointer" required>
                                                <option value="" disabled selected>Choose a location...</option>
                                                <option value="kampala-hq">Kampala HQ (Forest Mall)</option>
                                                <option value="kabalagala">Kampala (Kabalagala)</option>
                                                <option value="bukoto">Kampala (Bukoto)</option>
                                                <option value="juba">Juba, South Sudan</option>
                                            </select>
                                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-brand/40 pointer-events-none"></i>
                                        </div>
                                    </div>

                                    <!-- Treatment Selector -->
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Primary Interest / Treatment</label>
                                        <div class="relative">
                                            <select name="treatment_interest" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent appearance-none transition-colors cursor-pointer" required>
                                                <option value="" disabled selected>What can we help you with?</option>
                                                <optgroup label="Cosmetic Dermatology">
                                                    <option value="hydrafacial">HydraFacial</option>
                                                    <option value="chemical-peel">Chemical Peels</option>
                                                    <option value="dermapen-microneedling">Dermapen® Microneedling</option>
                                                </optgroup>
                                                <optgroup label="Anti-Aging">
                                                    <option value="Botox&reg;">Botox®</option>
                                                    <option value="fillers">Dermal Fillers</option>
                                                    <option value="sculptra">Sculptra Face Lift</option>
                                                </optgroup>
                                                <optgroup label="Laser & Body">
                                                    <option value="wonder-axon">Wonder® Axon Body Contouring</option>
                                                    <option value="laser-hair">Laser Hair Removal</option>
                                                    <option value="body-contouring">Body Contouring</option>
                                                </optgroup>
                                                <optgroup label="Medical Weight Loss">
                                                    <option value="allurion-weight-loss">Allurion® Gastric Balloon</option>
                                                    <option value="semaglutide-ozempic">Semaglutide / Ozempic</option>
                                                </optgroup>
                                                <optgroup label="Medical Dermatology">
                                                    <option value="acne">Acne Care</option>
                                                    <option value="scars">Scar Revision</option>
                                                    <option value="consultation">General Skin Consultation</option>
                                                </optgroup>
                                                <optgroup label="Wellness">
                                                    <option value="iv-therapy">IV Therapy Lounge</option>
                                                </optgroup>
                                            </select>
                                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-brand/40 pointer-events-none"></i>
                                        </div>
                                    </div>
                                    
                                    <!-- Date -->
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Preferred Date</label>
                                        <input type="date" name="appointment_date" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent transition-colors" required>
                                    </div>

                                    <!-- Time -->
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Preferred Time</label>
                                        <div class="relative">
                                            <select name="appointment_time" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent appearance-none transition-colors cursor-pointer" required>
                                                <option value="" disabled selected>Select time...</option>
                                                <option value="morning">Morning (9:00 AM - 12:00 PM)</option>
                                                <option value="afternoon">Afternoon (12:00 PM - 4:00 PM)</option>
                                                <option value="evening">Late Afternoon (4:00 PM - 6:00 PM)</option>
                                            </select>
                                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-brand/40 pointer-events-none"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Additional Message -->
                            <div>
                                <label class="block text-xs font-semibold text-brand-deeper uppercase tracking-widest mb-2">Message / Concern (Optional)</label>
                                <textarea name="message" rows="4" class="w-full bg-white border border-brand/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-accent transition-colors resize-y" placeholder="Please describe your concern or requirements"></textarea>
                            </div>

                            <div class="pt-6 border-t border-brand/10">
                                <button type="submit" class="btn-magnetic w-full magnetic-target">
                                    <span>Secure Appointment</span>
                                </button>
                                <p class="text-xs text-brand-muted mt-4 font-light text-center"><i class="fas fa-lock text-accent mr-1"></i> Your information is securely encrypted and kept strictly confidential.</p>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Checklist & Info (Col 4) -->
                <div class="lg:col-span-4 gs-reveal-text space-y-8">
                    <!-- Pre-Consultation Checklist -->
                    <div class="bg-brand-deeper text-white rounded-[32px] p-8 shadow-2xl relative overflow-hidden">
                        <div class="absolute inset-0 bg-accent/5"></div>
                        <h4 class="font-display text-2xl mb-6 relative z-10">Pre-Visit <i class="text-accent font-light">Checklist</i></h4>
                        <ul class="space-y-4 font-body text-sm font-light relative z-10 text-white/80">
                            <li class="flex items-start gap-3"><i class="far fa-check-square text-accent mt-1"></i> Arrive 15 minutes early to complete any necessary paperwork.</li>
                            <li class="flex items-start gap-3"><i class="far fa-check-square text-accent mt-1"></i> Bring a list of your current skincare products and medications.</li>
                            <li class="flex items-start gap-3"><i class="far fa-check-square text-accent mt-1"></i> Come with a clean, makeup-free face if possible.</li>
                            <li class="flex items-start gap-3"><i class="far fa-check-square text-accent mt-1"></i> Download and review your specific <a href="consent-forms" class="text-accent hover:underline font-semibold">Consent Forms</a>.</li>
                        </ul>
                    </div>

                    <!-- Direct Contact -->
                    <div class="glass-panel p-8 rounded-[32px] border border-brand/5 text-center group hover:bg-surface-warm transition-colors">
                        <div class="w-16 h-16 mx-auto bg-brand/5 rounded-full flex items-center justify-center text-brand text-2xl mb-4 group-hover:bg-accent group-hover:text-white transition-colors">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <h4 class="font-heading font-semibold text-brand-deeper mb-2">Prefer to chat?</h4>
                        <p class="text-sm text-brand-muted font-light mb-6">Our concierge team is available on WhatsApp.</p>
                        <a href="https://api.whatsapp.com/send?phone=256758232889" class="text-accent font-semibold text-sm hover:text-brand transition-colors">Message Us Now <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================
         VIDEO TESTIMONIALS & INSIGHTS
         ============================================ -->
    <?php include 'includes/video-testimonials.php'; ?>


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
