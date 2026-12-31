<?php
$pageCategory = "Resources";
$pageTitle = "Post-Treatment <i class='text-brand font-light'>Aftercare.</i>";
$pageDescription = "Proper aftercare is crucial for achieving optimal results and minimizing downtime. Download the specific instructions for your recent treatment.";
$canonicalUrl = "https://refineskinandbody.com/aftercare-in-entebbe";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">

    <!-- Internal Link & Breadcrumb Bar -->
    <div class="bg-surface-warm/60 border-b border-brand/5 py-2.5 relative z-20">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10 flex flex-wrap items-center justify-between text-xs text-brand-muted gap-2">
            <div class="flex items-center gap-2">
                <a href="/" class="hover:text-accent transition-colors">Home</a>
                <span class="text-gray-300">/</span>
                <a href="/aftercare" class="hover:text-accent font-semibold text-brand-deeper transition-colors">Aftercare</a>
                <span class="text-gray-300">/</span>
                <span class="text-accent font-medium">Entebbe Location</span>
            </div>
            <a href="/aftercare" class="inline-flex items-center gap-1.5 text-accent font-semibold hover:underline">
                <span>View Main Aftercare Page</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>

    <!-- Reusable Hero -->
    <?php include 'includes/page-hero.php'; ?>

    <section class="py-16 lg:py-24 bg-surface-warm min-h-[60vh]">
        <div class="max-w-[1200px] mx-auto px-6 lg:px-10">
            
            <!-- Search & Filter Bar -->
            <div class="glass-panel p-4 rounded-2xl bg-white border border-brand/5 mb-12 flex flex-col md:flex-row gap-4 items-center justify-between shadow-sm">
                <div class="relative w-full md:w-96">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-brand/30"></i>
                    <input type="text" id="pdfSearch" placeholder="Search aftercare (e.g. Fillers, Peel)..." class="w-full bg-surface-warm border-none rounded-xl pl-12 pr-4 py-3 text-sm focus:outline-none focus:ring-1 focus:ring-accent transition-all">
                </div>
                <div class="flex gap-2 w-full md:w-auto overflow-x-auto hide-scrollbar">
                    <button class="px-4 py-2 rounded-lg bg-brand text-white text-xs font-semibold whitespace-nowrap">All Aftercare</button>
                    <button class="px-4 py-2 rounded-lg bg-surface-cool text-brand-muted hover:text-brand text-xs font-semibold whitespace-nowrap transition-colors">Injectables</button>
                    <button class="px-4 py-2 rounded-lg bg-surface-cool text-brand-muted hover:text-brand text-xs font-semibold whitespace-nowrap transition-colors">Lasers & Devices</button>
                    <button class="px-4 py-2 rounded-lg bg-surface-cool text-brand-muted hover:text-brand text-xs font-semibold whitespace-nowrap transition-colors">Wellness</button>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="pdfGrid">
                
                <!-- PDF Box -->
                <div class="pdf-item glass-panel p-6 flex items-center justify-between group hover:bg-white transition-colors rounded-2xl cursor-pointer border border-brand/5 hover:border-brand/30 shadow-sm" data-category="injectables" data-title="Botox&reg; aftercare">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-brand/10 rounded-xl flex items-center justify-center text-brand text-xl">
                            <i class="far fa-file-pdf"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper text-sm">Botox® Aftercare</h4>
                            <p class="text-xs text-brand-muted font-light mt-1">115 KB PDF</p>
                        </div>
                    </div>
                    <i class="fas fa-download text-accent opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:-translate-y-1"></i>
                </div>

                <!-- PDF Box -->
                <div class="pdf-item glass-panel p-6 flex items-center justify-between group hover:bg-white transition-colors rounded-2xl cursor-pointer border border-brand/5 hover:border-brand/30 shadow-sm" data-category="injectables" data-title="dermal filler aftercare">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-brand/10 rounded-xl flex items-center justify-center text-brand text-xl">
                            <i class="far fa-file-pdf"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper text-sm">Dermal Filler Aftercare</h4>
                            <p class="text-xs text-brand-muted font-light mt-1">130 KB PDF</p>
                        </div>
                    </div>
                    <i class="fas fa-download text-accent opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:-translate-y-1"></i>
                </div>

                <!-- PDF Box -->
                <div class="pdf-item glass-panel p-6 flex items-center justify-between group hover:bg-white transition-colors rounded-2xl cursor-pointer border border-brand/5 hover:border-brand/30 shadow-sm" data-category="lasers & devices" data-title="co2 laser recovery">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-brand/10 rounded-xl flex items-center justify-center text-brand text-xl">
                            <i class="far fa-file-pdf"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper text-sm">CO2 Laser Recovery</h4>
                            <p class="text-xs text-brand-muted font-light mt-1">150 KB PDF</p>
                        </div>
                    </div>
                    <i class="fas fa-download text-accent opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:-translate-y-1"></i>
                </div>

                <!-- PDF Box -->
                <div class="pdf-item glass-panel p-6 flex items-center justify-between group hover:bg-white transition-colors rounded-2xl cursor-pointer border border-brand/5 hover:border-brand/30 shadow-sm" data-category="lasers & devices" data-title="laser hair removal aftercare">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-brand/10 rounded-xl flex items-center justify-center text-brand text-xl">
                            <i class="far fa-file-pdf"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper text-sm">LHR Aftercare</h4>
                            <p class="text-xs text-brand-muted font-light mt-1">90 KB PDF</p>
                        </div>
                    </div>
                    <i class="fas fa-download text-accent opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:-translate-y-1"></i>
                </div>

                <!-- PDF Box -->
                <div class="pdf-item glass-panel p-6 flex items-center justify-between group hover:bg-white transition-colors rounded-2xl cursor-pointer border border-brand/5 hover:border-brand/30 shadow-sm" data-category="wellness" data-title="iv therapy post-care">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-brand/10 rounded-xl flex items-center justify-center text-brand text-xl">
                            <i class="far fa-file-pdf"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-semibold text-brand-deeper text-sm">IV Therapy Post-Care</h4>
                            <p class="text-xs text-brand-muted font-light mt-1">75 KB PDF</p>
                        </div>
                    </div>
                    <i class="fas fa-download text-accent opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:-translate-y-1"></i>
                </div>

            </div>

            <div class="mt-20 glass-panel-dark p-8 rounded-[32px] bg-brand-deeper border border-brand-deeper shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h4 class="font-display text-2xl text-white mb-2">Urgent Concerns?</h4>
                    <p class="text-sm font-light text-white/70">If you experience any severe or unexpected reactions, please contact our emergency clinic line immediately.</p>
                </div>
                <a href="tel:+256758232889" class="btn-magnetic bg-accent text-brand-deeper border-none magnetic-target whitespace-nowrap">
                    <span><i class="fas fa-phone mr-2"></i> +256 758 232 889</span>
                </a>
            </div>

        </div>
    </section>

    <script>
        document.getElementById('pdfSearch').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('.pdf-item').forEach(item => {
                const title = item.getAttribute('data-title');
                if (title.includes(term)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
<?php include 'includes/locations-selector.php'; ?>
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
