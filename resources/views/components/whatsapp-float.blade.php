@php
    $whatsapp = setting('whatsapp', '+919302455550');
    $cleanNumber = preg_replace('/[^0-9]/', '', $whatsapp);
    $defaultMsg = urlencode(setting('whatsapp_message', 'Hello Metal Plus India, I would like to inquire about your engineering services.'));
@endphp

<!-- FLOATING WHATSAPP CTA -->
<a href="https://wa.me/{{ $cleanNumber }}?text={{ $defaultMsg }}" 
   target="_blank" 
   rel="noopener noreferrer"
   class="fixed bottom-6 right-6 z-40 bg-emerald-500 hover:bg-emerald-400 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-2xl shadow-emerald-950/60 transition-transform transform hover:scale-110 group border-2 border-white/20"
   title="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp text-3xl"></i>
  <span class="absolute right-16 bg-slate-900 text-white text-[11px] font-bold px-3 py-1.5 rounded-xl border border-slate-700 shadow-xl opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
    Quick Technical Chat
  </span>
</a>
