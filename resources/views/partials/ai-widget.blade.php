<div id="dkarsa-ai-fallback" hidden class="fixed bottom-5 right-5 z-50 max-w-xs rounded-2xl border border-amber-200 bg-white p-4 text-sm text-stone-700 shadow-xl" role="status">
    <strong class="block text-stone-900">Asisten D'Karsa sedang tidak tersedia.</strong>
    <span class="mt-1 block">Tim kami tetap dapat membantu Anda melalui WhatsApp.</span>
    <a class="mt-3 inline-flex rounded-xl bg-emerald-600 px-3 py-2 font-bold text-white" href="https://wa.me/6281234567890?text=Halo%20Admin%20D%27Karsa%2C%20saya%20butuh%20bantuan%20undangan%20digital">Hubungi WhatsApp</a>
</div>
<script
    id="dkarsa-ai-widget"
    src="{{ rtrim(config('services.ai_engine.url'), '/') }}/widget/widget.js"
    data-site-key="site_dkarsa_public"
    data-layer="l2"
    onerror="document.getElementById('dkarsa-ai-fallback').hidden = false; fetch('{{ route('dkarsa.ai-widget-event') }}', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({event:'widget_load_failed'}), keepalive:true}).catch(function(){});"
    defer
></script>
