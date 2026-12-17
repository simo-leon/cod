@php
    /*
     * Jemla chatbot widget. Rendered on every shop page through the
     * `bagisto.shop.layout.body.after` render event.
     *
     * The WhatsApp button sits bottom:24px on the locale's end side
     * (RTL: left, LTR: right), so the chat button sits on the
     * opposite side and the two never overlap.
     *
     * Stacking: the widget must sit above the sticky header (z-10)
     * but BELOW every drawer/modal layer — drawer overlay z-20,
     * drawer content z-[1000], modal z-[999], flash z-[1001].
     * It used to be z-index:9998, so the floating button covered
     * the open categories drawer (Simo's screenshot 2026-12-17:
     * "discution ia jat fo9 les category"). z-index:15 keeps the
     * button and panel above page content, and any open drawer
     * or modal covers them instead.
     */

    $chatSide = core()->getCurrentLocale()->direction === 'rtl' ? 'right' : 'left';
    $whatsappNumber = preg_replace('/[^0-9]/', '', (string) config('jemla-chat.whatsapp_number', '0699659213'));
    $whatsappIntl = str_starts_with($whatsappNumber, '0') ? '212'.substr($whatsappNumber, 1) : $whatsappNumber;
@endphp

<style>
    #jemla-chat-widget .jemla-chat-dot { animation: jemla-chat-blink 1.2s infinite; }
    #jemla-chat-widget .jemla-chat-dot:nth-child(3) { animation-delay: 0.2s; }
    #jemla-chat-widget .jemla-chat-dot:nth-child(4) { animation-delay: 0.4s; }
    @keyframes jemla-chat-blink { 0%, 80%, 100% { opacity: 0.25; } 40% { opacity: 1; } }
</style>

<div id="jemla-chat-widget" dir="rtl" lang="ar" style="position:fixed;bottom:24px;{{ $chatSide }}:24px;z-index:15;font-family:inherit;transition:opacity 0.2s,visibility 0.2s;">
    <!-- Chat panel -->
    <div
        id="jemla-chat-panel"
        style="display:none;position:absolute;bottom:72px;{{ $chatSide }}:0;width:360px;max-width:calc(100vw - 48px);height:520px;max-height:calc(100vh - 120px);background:#fff;border-radius:16px;box-shadow:0 8px 32px rgba(0,0,0,0.18);overflow:hidden;flex-direction:column;box-sizing:border-box;"
    >
        <div style="background:#0f2a43;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;flex:none;">
            <div>
                <div style="color:#fff;font-weight:700;font-size:15px;">مساعد جملة</div>
                <div style="color:rgba(255,255,255,0.8);font-size:12px;">كيجاوب بالدارجة على المنتجات والطلب</div>
            </div>
            <button type="button" id="jemla-chat-close" aria-label="سد" style="background:none;border:none;color:#fff;font-size:22px;cursor:pointer;padding:0;line-height:1;">&times;</button>
        </div>

        <div id="jemla-chat-messages" style="flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:10px;background:#f8fafc;"></div>

        <div style="padding:8px 12px 0 12px;display:flex;gap:6px;flex-wrap:wrap;background:#fff;">
            <button type="button" class="jemla-chat-chip" style="border:1px solid #dbe4ee;background:#fff;border-radius:999px;padding:6px 12px;font-size:12px;cursor:pointer;font-family:inherit;">واش الدفع عند الاستلام؟</button>
            <button type="button" class="jemla-chat-chip" style="border:1px solid #dbe4ee;background:#fff;border-radius:999px;padding:6px 12px;font-size:12px;cursor:pointer;font-family:inherit;">شحال كتاخد التوصيل؟</button>
            <button type="button" class="jemla-chat-chip" style="border:1px solid #dbe4ee;background:#fff;border-radius:999px;padding:6px 12px;font-size:12px;cursor:pointer;font-family:inherit;">كيفاش نطلب؟</button>
            <button type="button" class="jemla-chat-chip" style="border:1px solid #dbe4ee;background:#fff;border-radius:999px;padding:6px 12px;font-size:12px;cursor:pointer;font-family:inherit;">فين وصلات الطلبية ديالي؟</button>
        </div>

        {{--
            Jemla (2026-12-11 fix): the input must have min-width:0.
            A flex item defaults to min-width:auto, so the text input
            refused to shrink below its ~20-character intrinsic width
            and, in this RTL row, pushed the send button out of the
            panel's left edge (Simo's screenshot: "صيفط" cut off).
            The button is flex:none so it never shrinks or wraps.
        --}}
        <form id="jemla-chat-form" style="display:flex;gap:8px;padding:10px 12px;background:#fff;border-top:1px solid #eef2f7;box-sizing:border-box;">
            <input
                id="jemla-chat-input"
                type="text"
                maxlength="500"
                placeholder="كتب سؤالك هنا..."
                autocomplete="off"
                style="flex:1;min-width:0;border:1px solid #dbe4ee;border-radius:10px;padding:10px 12px;font-size:14px;outline:none;font-family:inherit;box-sizing:border-box;"
            >
            <button type="submit" style="flex:none;white-space:nowrap;background:#0f2a43;color:#fff;border:none;border-radius:10px;padding:0 16px;font-weight:700;font-size:14px;cursor:pointer;font-family:inherit;">صيفط</button>
        </form>

        <div style="padding:0 12px 10px 12px;background:#fff;text-align:center;">
            <a href="https://wa.me/{{ $whatsappIntl }}?text={{ urlencode('سلام، بغيت نسول على منتج فجملة') }}" target="_blank" rel="noopener" style="font-size:12px;color:#16a34a;text-decoration:none;">أو تواصل معانا فواتساب {{ $whatsappNumber }}</a>
        </div>
    </div>

    <!-- Floating button -->
    <button
        type="button"
        id="jemla-chat-toggle"
        aria-label="مساعد جملة"
        style="width:60px;height:60px;border-radius:50%;background:#0f2a43;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 16px rgba(15,42,67,0.4);transition:transform 0.2s;"
        onmouseover="this.style.transform='scale(1.1)'"
        onmouseout="this.style.transform='scale(1)'"
    >
        <svg width="28" height="28" viewBox="0 0 24 24" fill="#fff"><path d="M12 2C6.48 2 2 5.64 2 10.2c0 2.6 1.4 4.94 3.6 6.5-.1 1.05-.5 2.35-1.1 3.3l3.5-1c.9.35 1.95.5 3 .5h1c5.52 0 10-3.64 10-8.2S17.52 2 12 2zm-1 10.5H8.5v-1.5H11V8.5h1.5V11h2.5v1.5h-2.5V15H11v-2.5z"/></svg>
    </button>
</div>

<script>
(function () {
    var widget = document.getElementById('jemla-chat-widget');
    if (!widget || widget.dataset.jemlaChatReady) {
        return;
    }
    widget.dataset.jemlaChatReady = '1';

    var panel = document.getElementById('jemla-chat-panel');
    var toggle = document.getElementById('jemla-chat-toggle');
    var closeBtn = document.getElementById('jemla-chat-close');
    var messages = document.getElementById('jemla-chat-messages');
    var form = document.getElementById('jemla-chat-form');
    var input = document.getElementById('jemla-chat-input');
    var greeted = false;
    var busy = false;

    /*
     * Hide the widget while a drawer or modal is open (categories,
     * cart, filters, search...). Bagisto's drawer/modal components
     * set body overflow:hidden when they open and restore it on
     * close, so watch that. The low z-index above already puts
     * the button behind the drawer overlay; this also removes it
     * from view and from clicks. Panel state is preserved: if the
     * chat was open, it comes back as it was when the drawer
     * closes.
     */
    function syncWidgetVisibility() {
        var overlayOpen = document.body.style.overflow === 'hidden';
        widget.style.opacity = overlayOpen ? '0' : '1';
        widget.style.visibility = overlayOpen ? 'hidden' : 'visible';
        widget.style.pointerEvents = overlayOpen ? 'none' : 'auto';
    }

    if (window.MutationObserver && document.body) {
        new MutationObserver(syncWidgetVisibility).observe(document.body, {
            attributes: true,
            attributeFilter: ['style']
        });
        syncWidgetVisibility();
    }

    /*
     * Conversation memory: the last 6 turns are kept here, in the
     * visitor's browser only, and sent with each request so
     * follow-ups ("وشحال التوصيل ديالها؟") keep their context.
     * Nothing is stored server-side.
     */
    var conversation = [];

    var whatsappFallback = 'ما قدرتش نجاوب دابا، تواصل معانا فواتساب {{ $whatsappNumber }} وغادي نعاونوك.';

    function setPanel(open) {
        panel.style.display = open ? 'flex' : 'none';

        if (open && !greeted) {
            greeted = true;
            addBotText('سلام! أنا مساعد جملة. سولني على أي منتج، الثمن، التوصيل، أو الدفع عند الاستلام.');
        }
    }

    toggle.addEventListener('click', function () {
        setPanel(panel.style.display === 'none' || panel.style.display === '');
    });

    closeBtn.addEventListener('click', function () {
        setPanel(false);
    });

    function bubble(text, mine) {
        var div = document.createElement('div');
        div.style.maxWidth = '85%';
        div.style.padding = '10px 12px';
        div.style.borderRadius = '12px';
        div.style.fontSize = '14px';
        div.style.lineHeight = '1.6';
        div.style.whiteSpace = 'pre-wrap';
        div.style.wordBreak = 'break-word';
        div.style.alignSelf = mine ? 'flex-start' : 'flex-end';
        div.style.background = mine ? '#0f2a43' : '#fff';
        div.style.color = mine ? '#fff' : '#1f2937';
        div.style.boxShadow = mine ? 'none' : '0 1px 3px rgba(0,0,0,0.08)';
        div.style.textAlign = 'right';
        appendLinkified(div, text);
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    }

    function appendLinkified(container, text) {
        var urlPattern = /(https?:\/\/[^\s]+)/g;
        var lastIndex = 0;
        var match;

        while ((match = urlPattern.exec(text)) !== null) {
            if (match.index > lastIndex) {
                container.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
            }

            var link = document.createElement('a');
            link.href = match[0];
            link.target = '_blank';
            link.rel = 'noopener';
            link.textContent = match[0];
            link.style.color = 'inherit';
            container.appendChild(link);

            lastIndex = match.index + match[0].length;
        }

        if (lastIndex < text.length) {
            container.appendChild(document.createTextNode(text.slice(lastIndex)));
        }
    }

    function addBotText(text) {
        bubble(text, false);
    }

    /*
     * Thinking indicator: while the request is in flight the
     * customer sees "مساعد جملة كيفكر..." with animated dots
     * instead of an empty wait or an instant-looking answer.
     */
    function showThinking() {
        var div = document.createElement('div');
        div.id = 'jemla-chat-thinking';
        div.style.maxWidth = '85%';
        div.style.padding = '10px 12px';
        div.style.borderRadius = '12px';
        div.style.fontSize = '14px';
        div.style.lineHeight = '1.6';
        div.style.alignSelf = 'flex-end';
        div.style.background = '#fff';
        div.style.color = '#64748b';
        div.style.boxShadow = '0 1px 3px rgba(0,0,0,0.08)';
        div.style.textAlign = 'right';

        var label = document.createElement('span');
        label.textContent = 'مساعد جملة كيفكر';
        div.appendChild(label);

        for (var i = 0; i < 3; i++) {
            var dot = document.createElement('span');
            dot.className = 'jemla-chat-dot';
            dot.textContent = '.';
            div.appendChild(dot);
        }

        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    }

    function addProductCard(product) {
        var card = document.createElement('a');
        card.href = product.url;
        card.target = '_blank';
        card.rel = 'noopener';
        card.style.display = 'flex';
        card.style.gap = '10px';
        card.style.alignItems = 'center';
        card.style.background = '#fff';
        card.style.border = '1px solid #e2e8f0';
        card.style.borderRadius = '12px';
        card.style.padding = '8px';
        card.style.textDecoration = 'none';
        card.style.color = '#1f2937';
        card.style.alignSelf = 'stretch';

        if (product.image) {
            var img = document.createElement('img');
            img.src = product.image;
            img.alt = '';
            img.style.width = '56px';
            img.style.height = '56px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '8px';
            img.style.flex = 'none';
            card.appendChild(img);
        }

        var info = document.createElement('div');
        info.style.minWidth = '0';

        var name = document.createElement('div');
        name.textContent = product.name;
        name.style.fontSize = '13px';
        name.style.fontWeight = '700';
        name.style.overflow = 'hidden';
        name.style.textOverflow = 'ellipsis';
        name.style.whiteSpace = 'nowrap';
        info.appendChild(name);

        var price = document.createElement('div');
        price.textContent = product.price + (product.available ? '' : ' — ما متوفرش دابا');
        price.style.fontSize = '13px';
        price.style.color = '#0f2a43';
        info.appendChild(price);

        var cta = document.createElement('div');
        cta.textContent = 'شوف المنتج ←';
        cta.style.fontSize = '12px';
        cta.style.color = '#16a34a';
        info.appendChild(cta);

        card.appendChild(info);
        messages.appendChild(card);
        messages.scrollTop = messages.scrollHeight;
    }

    function send(text) {
        if (busy) {
            return;
        }

        text = (text || '').trim();

        if (!text) {
            return;
        }

        bubble(text, true);
        input.value = '';
        busy = true;

        var thinking = showThinking();
        var history = conversation.slice(-6);

        fetch('/api/jemla-chat', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify({message: text, history: history})
        })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                thinking.remove();
                addBotText(data.reply || whatsappFallback);

                conversation.push({role: 'user', text: text.slice(0, 1000)});
                conversation.push({role: 'model', text: String(data.reply || whatsappFallback).slice(0, 1000)});
                conversation = conversation.slice(-6);

                (data.products || []).forEach(function (product) {
                    if (product.url && product.name) {
                        addProductCard(product);
                    }
                });
            })
            .catch(function () {
                thinking.remove();
                addBotText(whatsappFallback);
            })
            .finally(function () {
                busy = false;
            });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        send(input.value);
    });

    Array.prototype.forEach.call(document.querySelectorAll('.jemla-chat-chip'), function (chip) {
        chip.addEventListener('click', function () {
            setPanel(true);
            send(chip.textContent);
        });
    });
})();
</script>
