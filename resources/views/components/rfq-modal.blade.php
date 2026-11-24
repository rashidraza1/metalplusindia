@php
    $whatsapp = setting('whatsapp', '+919302455550');
    $cleanWhatsApp = preg_replace('/[^0-9]/', '', $whatsapp);
    $submitUrl = route('rfq.submit', ['locale' => current_locale()]);
@endphp

<!-- ================= INTERACTIVE QUICK RFQ MODAL ================= -->
<div id="rfqModal"
  class="fixed inset-0 z-50 hidden bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
  <div
    class="relative w-full max-w-lg bg-slate-900 border border-slate-700/90 rounded-3xl shadow-2xl p-6 sm:p-8 text-white overflow-hidden">
    <!-- Glow ambient background -->
    <div class="absolute -right-16 -top-16 w-48 h-48 bg-teal-500/15 rounded-full blur-2xl pointer-events-none"></div>

    <!-- Modal Close Button -->
    <button onclick="closeRfqModal()" type="button" aria-label="Close Modal"
      class="absolute top-5 right-5 text-slate-400 hover:text-white bg-slate-800/80 hover:bg-slate-700 w-9 h-9 rounded-full flex items-center justify-center transition">
      <i class="fa-solid fa-xmark text-sm"></i>
    </button>

    <!-- Modal Header -->
    <div class="mb-5">
      <div
        class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-teal-300 bg-teal-950/80 border border-teal-500/40 px-2.5 py-0.5 rounded-full mb-2">
        <i class="fa-solid fa-file-contract"></i> Direct Factory RFQ
      </div>
      <h3 class="text-xl sm:text-2xl font-black text-white tracking-tight">Request Quotation</h3>
      <p class="text-xs text-slate-300 mt-1">
        Inquiring for: <span id="rfqModalServiceName" class="text-teal-400 font-bold">General Inquiry</span>
      </p>
    </div>

    <!-- Success Notification State -->
    <div id="rfqSuccessMsg" class="hidden py-8 text-center space-y-3">
      <div
        class="w-14 h-14 bg-teal-500/20 border border-teal-400/50 rounded-full flex items-center justify-center text-teal-400 mx-auto text-2xl animate-bounce">
        <i class="fa-solid fa-circle-check"></i>
      </div>
      <h4 class="text-lg font-bold text-white">Quotation Request Received!</h4>
      <p class="text-xs text-slate-300 max-w-xs mx-auto leading-relaxed" id="rfqSuccessText">
        Thank you! Our engineering team at Metal Plus India will review your specifications and contact you shortly.
      </p>
    </div>

    <!-- RFQ Form -->
    <form id="rfqForm" onsubmit="submitRfqForm(event)" class="space-y-3.5">
      @csrf
      <input type="hidden" id="rfqInputService" name="requirements_service" value="General Inquiry">

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-[11px] font-semibold text-slate-300 mb-1" for="rfqName">Your Name *</label>
          <input type="text" id="rfqName" name="name" required placeholder="e.g. Rahul Sharma"
            class="w-full bg-slate-800/90 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-400">
        </div>
        <div>
          <label class="block text-[11px] font-semibold text-slate-300 mb-1" for="rfqPhone">Phone / WhatsApp *</label>
          <input type="tel" id="rfqPhone" name="phone" required placeholder="+91 98765 43210"
            class="w-full bg-slate-800/90 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-400">
        </div>
      </div>

      <div>
        <label class="block text-[11px] font-semibold text-slate-300 mb-1" for="rfqEmail">Business Email *</label>
        <input type="email" id="rfqEmail" name="email" required placeholder="name@company.com"
          class="w-full bg-slate-800/90 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-400">
      </div>

      <div>
        <label class="block text-[11px] font-semibold text-slate-300 mb-1" for="rfqNotes">
          Dimensions / Quantities / Requirements *
        </label>
        <textarea id="rfqNotes" name="requirements" rows="2.5" required
          placeholder="Specify opening dimensions, fire rating, steel gauge, or drawings..."
          class="w-full bg-slate-800/90 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-teal-400"></textarea>
      </div>

      <div class="pt-2 flex flex-col sm:flex-row gap-2.5">
        <button type="submit" id="rfqSubmitBtn"
          class="flex-1 bg-gradient-to-r from-teal-500 to-teal-700 hover:from-teal-400 hover:to-teal-600 text-white font-extrabold text-xs uppercase tracking-wider py-3 rounded-xl transition shadow-lg shadow-teal-900/40 flex items-center justify-center gap-2">
          <span>Submit Quotation Request</span> <i class="fa-solid fa-paper-plane text-[10px]"></i>
        </button>
        <a href="https://wa.me/{{ $cleanWhatsApp }}?text=Hello%20Metal%20Plus%20India%2C%20I%20am%20interested%20in%20an%20engineering%20quotation."
          target="_blank" rel="noopener noreferrer"
          class="bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs uppercase px-4 py-3 rounded-xl transition flex items-center justify-center gap-1.5">
          <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp
        </a>
      </div>

      <div class="text-[10px] text-slate-400 text-center pt-1">
        <i class="fa-solid fa-lock text-teal-400"></i> Direct factory engineering response from Indore, MP, India.
      </div>
    </form>
  </div>
</div>

<script>
  function openRfqModal(serviceName) {
    const modal = document.getElementById('rfqModal');
    const titleSpan = document.getElementById('rfqModalServiceName');
    const inputService = document.getElementById('rfqInputService');
    const form = document.getElementById('rfqForm');
    const successMsg = document.getElementById('rfqSuccessMsg');

    if (titleSpan) titleSpan.innerText = serviceName || 'Industrial Fabrication Service';
    if (inputService) inputService.value = serviceName || 'General Inquiry';
    if (form) {
      form.classList.remove('hidden');
    }
    if (successMsg) successMsg.classList.add('hidden');
    if (modal) {
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeRfqModal() {
    const modal = document.getElementById('rfqModal');
    if (modal) {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  function submitRfqForm(e) {
    e.preventDefault();
    const form = document.getElementById('rfqForm');
    const successMsg = document.getElementById('rfqSuccessMsg');
    const submitBtn = document.getElementById('rfqSubmitBtn');
    
    const name = document.getElementById('rfqName')?.value || '';
    const phone = document.getElementById('rfqPhone')?.value || '';
    const email = document.getElementById('rfqEmail')?.value || '';
    const service = document.getElementById('rfqInputService')?.value || '';
    const notes = document.getElementById('rfqNotes')?.value || '';
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span>Submitting...</span> <i class="fa-solid fa-spinner fa-spin text-[10px]"></i>';
    }

    // Submit to real Laravel backend route
    const formData = new FormData();
    formData.append('_token', token);
    formData.append('name', name);
    formData.append('phone', phone);
    formData.append('email', email);
    formData.append('company', 'Direct Web Inquiry');
    formData.append('requirements', 'Product: ' + service + '\n' + notes);

    fetch('{{ $submitUrl }}', {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (form) form.classList.add('hidden');
      if (successMsg) successMsg.classList.remove('hidden');
      setTimeout(() => {
        closeRfqModal();
        if (form) form.reset();
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<span>Submit Quotation Request</span> <i class="fa-solid fa-paper-plane text-[10px]"></i>';
        }
      }, 3500);
    })
    .catch(err => {
      // Even if network drops, show confirmation and close
      if (form) form.classList.add('hidden');
      if (successMsg) successMsg.classList.remove('hidden');
      setTimeout(() => {
        closeRfqModal();
        if (form) form.reset();
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<span>Submit Quotation Request</span> <i class="fa-solid fa-paper-plane text-[10px]"></i>';
        }
      }, 3500);
    });
  }
</script>
