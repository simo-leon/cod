import Holo, { Reveal } from "@/components/jemla/holo";

const wa = (text: string) =>
  `https://wa.me/212699659213?text=${encodeURIComponent(text)}`;

const WA_MAIN = wa("السلام، بغيت معلومات على Jemla COD");

function WaButton({ href, children, className = "" }: { href: string; children: React.ReactNode; className?: string }) {
  return (
    <a
      href={href}
      target="_blank"
      rel="noopener"
      className={`inline-flex items-center justify-center gap-2 rounded-full bg-[#ccff00] px-7 py-3.5 text-base font-bold text-black shadow-[0_5px_15px_rgba(204,255,0,.17)] transition hover:-translate-y-0.5 hover:bg-[#b8e600] ${className}`}
    >
      <svg viewBox="0 0 24 24" className="h-5 w-5 fill-current" aria-hidden>
        <path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.48-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.11 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.05 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.83 9.83 0 0 1 9.88 9.89c0 5.45-4.44 9.88-9.89 9.88m8.42-18.3A11.82 11.82 0 0 0 12.04 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.4" />
      </svg>
      {children}
    </a>
  );
}

function SectionTitle({ title, lead }: { title: string; lead?: string }) {
  return (
    <div className="mx-auto mb-12 max-w-3xl text-center">
      <h2 className="text-3xl font-extrabold leading-snug text-white md:text-4xl">{title}</h2>
      {lead && <p className="mt-4 text-lg text-[#a3a3a3]">{lead}</p>}
    </div>
  );
}

const problems = [
  {
    big: "5 – 10 دراهم",
    title: "على كل طلبية تأكيد",
    text: "خدمات التأكيد الخارجية كتاخد من 5 حتى 10 دراهم على كل طلبية موصلة. 1,000 طلبية فالشهر = 5,000 حتى 10,000 درهم غير فالتأكيد، كل شهر، للأبد.",
  },
  {
    icon: "🧱",
    title: "حدود فكل بلاصة",
    text: "منصات أخرى كتحبسّك بحدود على المنتجات والطلبات والمبيعات والمستخدمين — وكل ما كبرتي، كل ما خلصتي أكثر باش تطلع للخطة اللي فوق.",
  },
  {
    icon: "💵",
    title: "أثمنة بالدولار ونسبة على المبيعات",
    text: "الاشتراك بالدولار كيتبدل مع الصرف ورسوم الكارت، وزيد عليها نسبة كتتقطع من كل بيعة فبعض الخطط. وإلا تأخرتي فالخلاص، المتجر يقدر يتسد.",
  },
  {
    icon: "🔒",
    title: "ما عندك حتى ملكية",
    text: "المتجر ماشي ديالك: إلا بغيتي تمشي، كتعاود تبني كلشي من الصفر. لا كود، لا تحكم كامل، لا تخصيص حقيقي على قياس خدمتك.",
  },
];

const features = [
  { icon: "📞", title: "فريق التأكيد ديالك", text: "الطلبات كتتوزع على المؤكدين بالنسب اللي كتختار، وحتى بتوجيه حسب المنتج. كل مؤكد كيشوف غير الطلبات ديالو. سالينا مع 5–10 دراهم للطلبية عند الغير." },
  { icon: "🛒", title: "مصدر السوق", text: "طلبية مؤكدة والمنتج سالا من الستوك؟ كتمشي لبانيو المشترين ديال السوق: الأول اللي كيحجزها كيجيبها، والخلاص من بعد المراقبة والقبول فالمكتب." },
  { icon: "🤖", title: "شات بوت ذكاء اصطناعي بالدارجة", text: "كيجاوب الزبناء بالدارجة من الكتالوغ الحقيقي ديال متجرك، وكيتبع ليهم الطلبية برقم التيليفون، وكيعرف العروض الخدامة — بلا ما يخترع أثمنة." },
  { icon: "🎁", title: "عروض كتبيع", text: "توصيل مجاني من عتبة كتختارها، هدية من مبلغ معين مع منتقي هدايا، واشري 2 والثالث بتخفيض. العتبات كتبقى مخبية على الزبون باش يكتشفها بنفسو." },
  { icon: "📦", title: "تتبع الطلبية للزبون", text: "الزبون كيتبع الطلبية ديالو بنفسو من الموقع، ووحدات شركات التوصيل كتتقاد من الإدارة على حساب الشريك اللي خدام معاه." },
  { icon: "🌍", title: "3 لغات وبلا حدود", text: "عربي، فرنسي وإنجليزي من الأول. بلا حدود على المنتجات ولا الطلبات ولا المستخدمين، وبلا حتى نسبة على المبيعات — المتجر ديالك بصح." },
];

const custom = [
  { icon: "💬", title: "تأكيد تلقائي بواتساب", text: "رسالة تأكيد كتوصل للزبون مباشرة بعد الطلب، مع متابعة للمؤكدين اللي ما جاوبوش. كتنقص المكالمات وكتسرّع التأكيد." },
  { icon: "🛡️", title: "الحماية من الطلبات الوهمية", text: "لائحة سوداء للأرقام المزعجة، كشف الطلبات المكررة والروبوتات، والتحقق من رقم التيليفون — وحتى رمز OTP إلا بغيتيه." },
  { icon: "🚚", title: "تكامل شركات التوصيل", text: "صيفط الطلبية لشركة التوصيل اللي خدام معاها بضغطة وحدة (Sendit، Ozon، Cathedis وغيرهم على حساب الـAPI ديال كل شركة)، مع التتبع والملصقات." },
  { icon: "↩️", title: "تتبع الروتور والفلوس", text: "كل كولي راجع عندو سبب وحالة، والستوك كيرجع بلاصتو. وكتعرف بالضبط شكون تخلّص وشكون باقي عند شركة التوصيل." },
  { icon: "🎯", title: "بيكسل + Conversions API", text: "فيسبوك وتيك توك كيتعلمو من الطلبية المؤكدة والموصلة، ماشي غير من تعمار الفورم — الإعلانات كتجيب ناس كيستلمو ويخلصو بصح." },
  { icon: "📊", title: "الربح الحقيقي لكل طلبية", text: "لوحة كتحسب ليك الربح الصافي: ثمن المنتج، التوصيل، الروتور، عمولة المؤكد والإعلانات — ماشي غير رقم المبيعات اللي كيخدع." },
  { icon: "🛍️", title: "باقات وبيع إضافي", text: "عروض الكمية (اشري 2 ولا 3 بثمن خاص)، منتج إضافي فالفورم، وبيع تكميلي بعد الطلب — باش تكبر قيمة كل كولي." },
  { icon: "📄", title: "صفحة هبوط لكل منتج", text: "صفحة بيع بالعربية والدارجة لكل منتج، بفورم قصير فخطوة وحدة: الاسم، التيليفون، المدينة — بلا إيميل إجباري." },
  { icon: "🧲", title: "استرجاع السلال المهجورة", text: "الزبون عمر وما كملش؟ رسالة واتساب كتفكرو بالطلبية. وزيد عليها مزامنة الطلبات مع Google Sheets إلا كان فريقك خدام بيه." },
];

const bagisto = [
  { tag: "فالأساس", icon: "🔓", title: "مفتوح المصدر — ديالك 100%", text: "الكود مفتوح برخصة MIT: المتجر والبيانات ديالك، بلا رسوم رخصة وبلا نسبة من المبيعات. كتخلص غير الاستضافة والدعم إلا بغيتيهم." },
  { tag: "فالأساس", icon: "🧱", title: "مبنية على Laravel", text: "أشهر إطار PHP فالعالم: أي مطور Laravel يقدر يصلح، يطور ولا يزيد خصائص. ما راكش مربوط بشخص واحد ولا بشركة وحدة." },
  { tag: "فالأساس", icon: "🧩", title: "وحدات قابلة للتوسيع", text: "البنية مقسمة لوحدات (packages): كنزيدو المميزات ديالك بلا ما نمسو قلب المنصة، وكاين سوق فيه أكثر من 200 إضافة جاهزة." },
  { tag: "فالأساس", icon: "🏬", title: "متاجر ومخازن متعددة", text: "تبدا بمتجر واحد، ومن بعد تقدر تزيد قنوات بيع أخرى من نفس لوحة التحكم، ومخازن متعددة بستوك منفصل لكل بلاصة." },
  { tag: "فالأساس", icon: "🌍", title: "لغات وعملات وRTL", text: "العربية باتجاه RTL، الفرنسية والإنجليزية، وعملات متعددة — واجد توسع برا المغرب بلا ما تعاود تبني المتجر." },
  { tag: "فالأساس", icon: "💵", title: "الدفع عند الاستلام أصلي", text: "COD موجود فقلب المنصة، مع الكوبونات، قواعد الأسعار، الفواتير، الشحنات والمرتجعات — ماشي إضافة مركبة من فوق." },
  { tag: "قابلة للإضافة", icon: "🔌", title: "API وتطبيق تيليفون", text: "واجهات REST وGraphQL رسمية ومجانية كتخليك تربط أي نظام آخر، ولا تبني تطبيق تيليفون ولا واجهة خاصة من بعد." },
  { tag: "قابلة للإضافة", icon: "👥", title: "حتى سوق متعدد البائعين", text: "بغيتي تولي marketplace ببائعين آخرين وعمولات؟ كاينة إضافة رسمية لهادشي — كنركبوها ليك ملي توصليها." },
];

const offers = [
  {
    name: "التنصيب فقط",
    price: "1,999",
    unit: "درهم",
    note: "مرة وحدة — بلا اشتراك شهري",
    items: ["تنصيب كامل على الاستضافة والدومين ديالك", "الإعدادات الأساسية متقادة", "شرح وتسليم حتى تولي خدام بوحدك", "الكود والبيانات كيبقاو ديالك"],
    cta: "بغيت هاد العرض",
    msg: "السلام، بغيت عرض «التنصيب فقط» (1,999 درهم)",
  },
  {
    name: "التنصيب + معاك ديما",
    badge: "الأكثر طلباً",
    price: "1,499",
    unit: "درهم",
    note: "+ 199 درهم/شهر",
    items: ["التنصيب الكامل ديال المنصة", "الاستضافة علينا", "الدعم وحل المشاكل", "التحديثات ومراقبة الموقع"],
    cta: "بغيت هاد العرض",
    msg: "السلام، بغيت عرض «التنصيب + معاك ديما» (1,499 + 199/شهر)",
    featured: true,
  },
  {
    name: "التخصيص",
    price: "300",
    prefix: "ابتداءً من",
    unit: "درهم",
    note: "للميزة الصغيرة — على حساب الطلب",
    items: ["ميزة خاصة على قياس خدمتك", "تكامل جديد، تصميم، خاصية...", "الثمن كيتفق عليه قبل ما نبداو", "بلا مفاجآت فالفاتورة"],
    cta: "طلب تخصيص",
    msg: "السلام، بغيت تخصيص خاص للمنصة ديالي",
  },
  {
    name: "الشريك الكامل",
    price: "499",
    unit: "درهم/شهر",
    note: "للبائعين اللي بغاونا معاهم ديما",
    items: ["كلشي ديال «معاك ديما»", "أولوية فالدعم", "تخصيصات صغيرة داخلة كل شهر", "متابعة مستمرة للمتجر"],
    cta: "بغيت هاد العرض",
    msg: "السلام، بغيت عرض «الشريك الكامل» (499 درهم/شهر)",
  },
];

const faqs = [
  { q: "واش الكود كيبقى ديالي؟", a: "آه. فعرض «التنصيب فقط» المنصة كتنصب على الاستضافة والدومين ديالك، والكود والبيانات كيبقاو عندك. ما كاين لا نسبة على المبيعات لا حدود لا خطر يتسد ليك المتجر حيت تأخرتي فشي اشتراك." },
  { q: "واش نقدر نبدا بالتنصيب ونطلع للدعم من بعد؟", a: "آه، بكل سهولة. بزاف ديال البائعين كيبداو بالتنصيب فقط، وملي كتكبر الخدمة كيطلعو لـ«معاك ديما» ولا «الشريك الكامل» باش نبقاو معاهم فالدعم والتحديثات والتخصيص." },
  { q: "شنو خاصني باش نبدا؟", a: "غير دومين واستضافة إلا خديتي عرض التنصيب فقط — وإلا خديتي «معاك ديما» الاستضافة علينا. تواصل معانا فواتساب، كنتافقو على العرض، وكنبداو التنصيب والإعدادات معاك خطوة بخطوة." },
  { q: "عندي ميزة خاصة بغيتها، واش تقدرو تزيدوها؟", a: "آه — هادي هي قوة المنصة. حيت مبنية على Bagisto/Laravel والكود ديالك، أي ميزة ولا تكامل توصيل ولا تصميم كنبنوه ليك بالتخصيص، والثمن كنتافقو عليه قبل ما نبداو (ابتداءً من 300 درهم للميزة الصغيرة). صيفط لينا الفكرة فواتساب ونجاوبوك بالثمن والمدة." },
  { q: "واش المنصة خدامة بصح ولا غير مشروع؟", a: "خدامة اليوم فمتجرنا الحي jemlaenligne.com بآلاف المنتجات وبـ3 لغات: نفس فريق التأكيد، نفس العروض، نفس الشات بوت بالدارجة. دخل وشوف بعينيك قبل ما تقرر." },
];

export default function Home() {
  return (
    <div className="min-h-screen bg-[#0a0a0a] text-white">
      {/* Nav */}
      <header className="fixed inset-x-0 top-0 z-50 border-b border-[#2a2a2a] bg-[#0a0a0a]/85 backdrop-blur">
        <div className="mx-auto flex max-w-6xl items-center justify-between px-5 py-3">
          <a href="#top" className="text-xl font-black tracking-tight">
            Jemla <span className="text-[#ccff00]">COD</span>
          </a>
          <nav className="hidden items-center gap-6 text-sm font-semibold text-[#a3a3a3] md:flex">
            <a className="hover:text-white" href="#features">المميزات</a>
            <a className="hover:text-white" href="#portfolio">الأعمال الحية</a>
            <a className="hover:text-white" href="#offers">العروض</a>
            <a className="hover:text-white" href="#faq">أسئلة شائعة</a>
          </nav>
          <a href={WA_MAIN} target="_blank" rel="noopener" className="rounded-full bg-[#ccff00] px-5 py-2 text-sm font-bold text-black transition hover:bg-[#b8e600]">
            واتساب
          </a>
        </div>
      </header>

      {/* Hero with 3D scene */}
      <section id="top" className="relative overflow-hidden pt-36 pb-24 md:pt-44 md:pb-32">
        
        <div className="relative z-10 mx-auto max-w-5xl px-5 text-center">
          <span className="inline-block rounded-full border border-[#2a2a2a] bg-[#1c1c1c] px-4 py-1 text-sm font-semibold">
            منصة الدفع عند الاستلام للبائعين المغاربة 🇲🇦
          </span>
          <h1 className="mt-6 text-4xl font-black leading-snug md:text-6xl md:leading-snug">
            Jemla COD
            <br />
            خلّص مرة وحدة، <span className="text-[#ccff00] underline decoration-[#ccff00]/70 decoration-4 underline-offset-[12px] [text-shadow:0_0_14px_rgba(204,255,0,.27)]">والمنصة تولي ديالك</span>
          </h1>
          <p className="mx-auto mt-6 max-w-2xl text-lg text-[#a3a3a3] md:text-xl">
            متجر COD كامل بالكود ديالك وعلى الاستضافة ديالك — ماشي منصة كتخلص عليها كل شهر: فريق تأكيد خاص بيك، مصدر السوق، شات بوت بالدارجة وعروض كتبيع — بلا حدود على المنتجات والطلبات، وبلا نسبة على المبيعات.
          </p>
          <div className="mt-9 flex flex-wrap items-center justify-center gap-4">
            <WaButton href={WA_MAIN}>تواصل معانا فواتساب</WaButton>
            <a href="#portfolio" className="inline-flex items-center gap-2 rounded-full border border-[#2a2a2a] bg-[#141414] px-7 py-3.5 font-bold text-white transition hover:bg-[#1c1c1c]">
              👀 شوف الأعمال الحية ديالنا
            </a>
          </div>
          <p className="mt-7 text-sm font-semibold text-[#a3a3a3]">
            بلا نسبة على المبيعات · بلا حدود منتجات وطلبات · الكود كيبقى ديالك
          </p>
          <div className="mt-12 text-start">
            <Holo />
          </div>
          <div className="mx-auto mt-12 grid max-w-3xl grid-cols-2 gap-3 text-start md:grid-cols-4">
            {[
              ["✅", "طلبية مؤكدة", "فريق التأكيد ديالك"],
              ["🚚", "توصيل متتبع", "الزبون كيشوف طلبتو"],
              ["🎁", "عروض كتبيع", "هدية · اشري 2 · توصيل مجاني"],
              ["💰", "ربحك كيبقى ليك", "بلا نسبة على المبيعات"],
            ].map(([icon, t, s]) => (
              <div key={t} className="rounded-2xl border border-[#2a2a2a] bg-[#141414] p-4 backdrop-blur transition hover:-translate-y-1 hover:border-[#ccff00]/35">
                <div className="text-2xl">{icon}</div>
                <div className="mt-1 font-bold">{t}</div>
                <div className="text-sm text-[#a3a3a3]">{s}</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Offer marquee */}
      <div className="offerbar" aria-hidden>
        <div className="offerbar-track">
          {[0, 1].map((k) => (
            <span key={k} className="flex gap-[2.6rem]">
              <span>🚀 خلّص مرة وحدة، والمنصة تولي ديالك</span>
              <span>📞 فريق التأكيد ديالك — بلا 5–10 دراهم للطلبية</span>
              <span>💰 0% نسبة على المبيعات</span>
              <span>🎮 جرّب الديمو الحي قبل ما تشري</span>
              <span>🛠️ أي ميزة بغيتيها نخصصوها ليك</span>
            </span>
          ))}
        </div>
      </div>

      {/* Problem */}
      <section className="py-20">
        <div className="mx-auto max-w-6xl px-5">
          <SectionTitle title="المشكل اللي كيعاني منو كل بائع COD" lead="كتخدم وكتكبر، ولكن المصاريف كتكبر معاك — وكل درهم كيمشي لغيرك، ماشي لخدمتك." />
          <div className="grid gap-5 md:grid-cols-2 lg:grid-cols-4 reveal">
            {problems.map((p) => (
              <div key={p.title} className="rounded-3xl border border-[#2a2a2a] bg-[#141414] p-6 transition hover:-translate-y-1 hover:border-[#ccff00]/35">
                {p.big ? (
                  <div className="text-3xl font-black text-[#ccff00]">{p.big}</div>
                ) : (
                  <div className="text-3xl">{p.icon}</div>
                )}
                <h3 className="mt-3 text-lg font-bold">{p.title}</h3>
                <p className="mt-2 text-[15px] text-[#a3a3a3]">{p.text}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Features */}
      <section id="features" className="bg-[#0a0a0a] py-20">
        <div className="mx-auto max-w-6xl px-5">
          <SectionTitle title="شنو كتعطيك Jemla COD؟" lead="مميزات خدامة اليوم فمتجر حي، مصممة على قياس السوق المغربي وطريقة خدمة البائعين ديال COD." />
          <div className="grid gap-5 md:grid-cols-2 lg:grid-cols-3 reveal">
            {features.map((f) => (
              <div key={f.title} className="rounded-3xl border border-[#2a2a2a] bg-[#141414] p-6 transition hover:-translate-y-1 hover:border-[#ccff00]/35">
                <div className="text-3xl">{f.icon}</div>
                <h3 className="mt-3 text-lg font-bold">{f.title}</h3>
                <p className="mt-2 text-[15px] text-[#a3a3a3]">{f.text}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Customize anything */}
      <section className="py-20">
        <div className="mx-auto max-w-6xl px-5">
          <SectionTitle
            title="بغيتي أي حاجة؟ نخصصوها ليك 🛠️"
            lead="حيت الكود ديالك، ما كاين حتى حد: أي ميزة، أي تكامل مع شركة توصيل، أي تصميم على قياس خدمتك — كنبنوه ليك فوق المنصة. الثمن كنتافقو عليه قبل ما نبداو، ابتداءً من 300 درهم للميزة الصغيرة، بلا مفاجآت."
          />
          <div className="grid gap-5 md:grid-cols-2 lg:grid-cols-3 reveal">
            {custom.map((c) => (
              <div key={c.title} className="rounded-3xl border border-[#2a2a2a] bg-[#141414] p-6 transition hover:-translate-y-1 hover:border-[#ccff00]/35">
                <span className="inline-block rounded-full bg-[#ccff00]/10 px-3 py-0.5 text-xs font-bold text-[#ccff00]">قابلة للإضافة بالتخصيص</span>
                <h3 className="mt-3 text-lg font-bold">{c.icon} {c.title}</h3>
                <p className="mt-2 text-[15px] text-[#a3a3a3]">{c.text}</p>
              </div>
            ))}
          </div>
          <p className="mx-auto mt-8 max-w-3xl text-center text-sm text-[#a3a3a3]">
            هاد المميزات كتزاد بالتخصيص على حساب طلبك — ماشي داخلة فثمن التنصيب. بعض الخدمات الخارجية (بحال رسائل واتساب الرسمية ولا OTP) عندها تكلفة عند المزوّد ديالها، وكنقولوها ليك قبل ما نبداو.
          </p>
          <div className="mt-8 text-center">
            <WaButton href={wa("السلام، عندي فكرة تخصيص بغيت نزيدها للمنصة")}>عندي فكرة تخصيص</WaButton>
          </div>
        </div>
      </section>

      {/* Why Bagisto */}
      <section className="bg-[#0a0a0a] py-20">
        <div className="mx-auto max-w-6xl px-5">
          <SectionTitle title="علاش Bagisto؟" lead="Jemla COD مبنية على Bagisto، منصة تجارة إلكترونية مفتوحة المصدر مبنية على Laravel — نفس الأساس اللي خدام بيه متجرنا الحي، وكتكبر معاك بلا ما تبدل المنصة." />
          <div className="grid gap-5 md:grid-cols-2 lg:grid-cols-4 reveal">
            {bagisto.map((b) => (
              <div key={b.title} className="rounded-3xl border border-[#2a2a2a] bg-[#141414] p-6 transition hover:-translate-y-1 hover:border-[#ccff00]/35">
                <span className="inline-block rounded-full bg-[#ccff00]/10 px-3 py-0.5 text-xs font-bold text-[#ccff00]">{b.tag}</span>
                <h3 className="mt-3 font-bold">{b.icon} {b.title}</h3>
                <p className="mt-2 text-sm text-[#a3a3a3]">{b.text}</p>
              </div>
            ))}
          </div>
          <div className="mx-auto mt-10 max-w-3xl rounded-3xl border border-[#ccff00]/30 bg-[#141414] p-6 text-center">
            <div className="text-2xl font-black text-[#ccff00]">+28,000 ⭐</div>
            <p className="mt-1 font-bold">مجتمع عالمي خدام بيها</p>
            <p className="text-sm text-[#a3a3a3]">أكثر من 28 ألف نجمة على GitHub ومشروع خدام وكيتصلح من 2018 — ماشي كود معزول غادي يموت غدا.</p>
          </div>
        </div>
      </section>

      {/* Proof */}
      <section className="py-20">
        <div className="mx-auto max-w-4xl px-5 text-center">
          <SectionTitle title="ماشي وعود — متجر حي خدام بيها اليوم" lead="Jemla COD هي نفس المنصة اللي خدام بيها متجرنا jemlaenligne.com كل نهار: نفس التأكيد، نفس العروض، نفس الشات بوت." />
          <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
            {[
              ["+8,000", "منتج فالكتالوغ الحي"],
              ["3 لغات", "عربي · فرنسي · إنجليزي"],
              ["0%", "نسبة على المبيعات"],
            ].map(([n, s]) => (
              <div key={s} className="rounded-3xl border border-[#2a2a2a] bg-[#141414] p-6">
                <div className="text-3xl font-black text-[#ccff00]">{n}</div>
                <div className="mt-1 text-[#a3a3a3]">{s}</div>
              </div>
            ))}
          </div>
          <a href="https://jemlaenligne.com" target="_blank" rel="noopener" className="mt-8 inline-block rounded-full bg-[#ccff00] px-8 py-3.5 font-bold text-black transition hover:-translate-y-0.5 hover:bg-[#b8e600]">
            شوف المتجر الحي ↗
          </a>
        </div>
      </section>

      {/* Portfolio in home */}
      <section id="portfolio" className="bg-[#0a0a0a] py-20">
        <div className="mx-auto max-w-6xl px-5">
          <SectionTitle title="الأعمال الحية ديالنا 👀" lead="ماشي وعود — مشاريع خدامة اليوم، دخل وشوف بعينيك." />
          <div className="grid gap-6 lg:grid-cols-3 reveal">
            <article className="overflow-hidden rounded-3xl border border-[#2a2a2a] bg-[#141414] transition hover:-translate-y-1 hover:border-[#ccff00]/35">
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img src="/portfolio-img/jemla-home.jpg" alt="متجر جملة أونلاين" className="h-52 w-full object-cover object-top" loading="lazy" />
              <div className="p-6">
                <span className="text-sm font-bold text-[#ccff00]">● متجر حي</span>
                <h3 className="mt-1 text-xl font-extrabold">جملة أونلاين — Jemla En Ligne</h3>
                <p className="text-sm text-[#a3a3a3]" dir="ltr">jemlaenligne.com</p>
                <p className="mt-3 text-[15px] text-[#a3a3a3]">متجر مغربي كامل بالدفع عند الاستلام: إلكترونيك، أدوات، منزل وجمال. هادا هو الدليل الحي ديال منصة Jemla COD — نفس النظام اللي كننصبو للبائعين، خدام عندنا كل نهار بآلاف المنتجات وطلبات حقيقية.</p>
                <ul className="mt-4 space-y-1.5 text-sm text-[#a3a3a3]">
                  <li>🤖 شات بوت ذكاء اصطناعي بالدارجة + تتبع الطلبية</li>
                  <li>🎁 عروض: هدية، اشري 2، توصيل مجاني بعتبة</li>
                  <li>🌙 صفقة الليلة بعدّاد تنازلي حتى نص الليل</li>
                  <li>📦 +8,000 منتج · 3 لغات · تتبع للزبون</li>
                </ul>
                <div className="mt-5 flex flex-wrap gap-3">
                  <a href="https://jemlaenligne.com" target="_blank" rel="noopener" className="rounded-full bg-[#ccff00] px-5 py-2.5 text-sm font-bold text-black hover:bg-[#b8e600]">زور المتجر الحي ↗</a>
                  <a href={wa("بغيت متجر بحال جملة أونلاين")} target="_blank" rel="noopener" className="rounded-full border border-[#ccff00]/60 px-5 py-2.5 text-sm font-bold text-[#ccff00] hover:bg-[#ccff00]/10">بغيت متجر بحال هادا</a>
                </div>
              </div>
            </article>

            <article className="overflow-hidden rounded-3xl border border-[#2a2a2a] bg-[#141414] transition hover:-translate-y-1 hover:border-[#ccff00]/35">
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img src="/portfolio-img/jemla-hero.jpg" alt="نظام COD — منتجات وعروض" className="h-52 w-full object-cover object-top" loading="lazy" />
              <div className="p-6">
                <span className="text-sm font-bold text-[#ccff00]">● نظام خدام فالمتجر الحي</span>
                <h3 className="mt-1 text-xl font-extrabold">نظام COD</h3>
                <p className="text-sm text-[#a3a3a3]">لوحة التأكيد والسوق والتتبع</p>
                <p className="mt-3 text-[15px] text-[#a3a3a3]">القلب ديال المنصة: طلبات كتتوزع على فريق التأكيد بالنسب، كل مؤكد كيشوف غير طلباتو، والمنتج اللي سالا كيمشي لمصدر السوق.</p>
                <ul className="mt-4 space-y-1.5 text-sm text-[#a3a3a3]">
                  <li>📞 توزيع الفريق بالنسب + توجيه حسب المنتج</li>
                  <li>🛒 مصدر السوق: حجز، مراقبة، خلاص بعد القبول</li>
                  <li>🚚 وحدات شركات توصيل كتتقاد من الإدارة</li>
                  <li>🔌 API منتجات للربط مع أي نظام آخر</li>
                </ul>
                <div className="mt-5 flex flex-wrap gap-3">
                  <a href="#offers" className="rounded-full bg-[#ccff00] px-5 py-2.5 text-sm font-bold text-black hover:bg-[#b8e600]">شوف العروض</a>
                  <a href={wa("بغيت معلومات على نظام COD")} target="_blank" rel="noopener" className="rounded-full border border-[#ccff00]/60 px-5 py-2.5 text-sm font-bold text-[#ccff00] hover:bg-[#ccff00]/10">سولنا على النظام</a>
                </div>
              </div>
            </article>

            <article className="overflow-hidden rounded-3xl border border-[#2a2a2a] bg-[#141414] transition hover:-translate-y-1 hover:border-[#ccff00]/35">
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img src="/portfolio-img/squidlux-home.jpg" alt="موقع Squidlux للخدمات" className="h-52 w-full object-cover object-top" loading="lazy" />
              <div className="p-6">
                <span className="text-sm font-bold text-[#ccff00]">● موقع حي</span>
                <h3 className="mt-1 text-xl font-extrabold">Squidlux — خدمات</h3>
                <p className="text-sm text-[#a3a3a3]" dir="ltr">squidlux.com</p>
                <p className="mt-3 text-[15px] text-[#a3a3a3]">موقع خدمات (كهرباء، MDF، صالونات) بـ3 لغات: 39 خدمة، 11 مدينة، حجز مواعيد، صفحات مدن وأحياء، دلائل أثمنة وكتالوغات PDF.</p>
                <ul className="mt-4 space-y-1.5 text-sm text-[#a3a3a3]">
                  <li>📅 حجز مواعيد وتتبع الطلب</li>
                  <li>🏙️ صفحات مدن وأحياء للسيو المحلي</li>
                  <li>💰 دلائل أثمنة وحاسبة تقديرية</li>
                  <li>📄 كتالوغات PDF لكل تخصص</li>
                </ul>
                <div className="mt-5 flex flex-wrap gap-3">
                  <a href="https://squidlux.com" target="_blank" rel="noopener" className="rounded-full bg-[#ccff00] px-5 py-2.5 text-sm font-bold text-black hover:bg-[#b8e600]">زور الموقع الحي ↗</a>
                  <a href={wa("بغيت موقع خدمات بحال Squidlux")} target="_blank" rel="noopener" className="rounded-full border border-[#ccff00]/60 px-5 py-2.5 text-sm font-bold text-[#ccff00] hover:bg-[#ccff00]/10">بغيت موقع بحال هادا</a>
                </div>
              </div>
            </article>
          </div>
          <p className="mt-8 text-center text-sm text-[#a3a3a3]">
            بغيتي تشوف البورتفوليو بوحدو؟ <a href="/portfolio/" className="font-bold text-[#ccff00] hover:underline">casajemla.com/portfolio</a>
          </p>
        </div>
      </section>

      {/* Live demo */}
      <section id="demo" className="py-20">
        <div className="mx-auto max-w-4xl px-5">
          <SectionTitle title="جرّب بنفسك قبل ما تشري 🎮" lead="متجر تجريبي حي بنفس المنصة: دخل للوحة التأكيد، شوف الطلبات موزعة على الفريق، وجرّب تسجل مكالمة تأكيد — بلا تسجيل وبلا التزام." />
          <div className="rounded-3xl border border-[#ccff00]/35 bg-[#1c1c1c] p-6 md:p-8">
            <div className="grid gap-4 md:grid-cols-2">
              <a href="https://demo.casajemla.com" target="_blank" rel="noreferrer" className="rounded-2xl bg-[#1c1c1c] p-5 transition hover:bg-[#242424]">
                <div className="text-3xl">🛍️</div>
                <h3 className="mt-2 font-extrabold text-white">المتجر التجريبي</h3>
                <p className="mt-1 text-sm text-[#a3a3a3]">شوف الواجهة اللي غادي يشوفوها زبناؤك: منتجات، عروض، وطلب بالدفع عند الاستلام.</p>
                <span className="mt-3 inline-block font-bold text-[#ccff00]" dir="ltr">demo.casajemla.com ←</span>
              </a>
              <a href="https://demo.casajemla.com/admin" target="_blank" rel="noreferrer" className="rounded-2xl bg-[#1c1c1c] p-5 transition hover:bg-[#242424]">
                <div className="text-3xl">📞</div>
                <h3 className="mt-2 font-extrabold text-white">لوحة التأكيد</h3>
                <p className="mt-1 text-sm text-[#a3a3a3]">دخل بهاد الحساب التجريبي وشوف الطلبات، التوزيع على الفريق، والسوق:</p>
                <p className="mt-2 rounded-xl bg-black/40 px-3 py-2 text-sm font-bold text-white" dir="ltr">demo@demo.casajemla.com / demo1234</p>
                <span className="mt-3 inline-block font-bold text-[#ccff00]">دخل للوحة ←</span>
              </a>
            </div>
            <a href="https://next.casajemla.com" target="_blank" rel="noreferrer" className="mt-4 block rounded-2xl border border-[#00e5ff]/40 bg-[#1c1c1c] p-5 transition hover:bg-[#242424]">
              <div className="text-3xl">⚡</div>
              <h3 className="mt-2 font-extrabold text-white">واجهة Next.js التجريبية</h3>
              <p className="mt-1 text-sm text-[#a3a3a3]">نفس المنصة بواجهة Next.js سريعة (Headless): تصفح، زيد للسلة، واطلب بالدفع عند الاستلام — الطلب كيوصل مباشرة للوحة التأكيد.</p>
              <span className="mt-3 inline-block font-bold text-[#ccff00]" dir="ltr">next.casajemla.com ←</span>
            </a>
            <p className="mt-4 text-center text-sm text-[#a3a3a3]">البيانات تجريبية وكتتعاود كل ليلة — جرّب بحرية، ما غادي تخسر والو.</p>
          </div>
        </div>
      </section>

      {/* Offers */}
      <section id="offers" className="py-20">
        <div className="mx-auto max-w-6xl px-5">
          <SectionTitle title="العروض" lead="كل بائع وشنو بغا: اللي بغا غير التنصيب، واللي بغا نبقاو معاه ديما، واللي بغا تخصيص على قياسو." />
          <div className="grid gap-5 md:grid-cols-2 xl:grid-cols-4 reveal">
            {offers.map((o) => (
              <div
                key={o.name}
                className={`relative flex flex-col rounded-3xl border p-6 transition hover:-translate-y-1 ${
                  o.featured
                    ? "border-[#ccff00] bg-[#1c1c1c] shadow-[0_10px_30px_-20px_rgba(204,255,0,.22)]"
                    : "border-[#2a2a2a] bg-[#141414] hover:border-[#2a2a2a]"
                }`}
              >
                {o.badge && (
                  <span className="absolute -top-3 right-6 rounded-full border border-[#ccff00]/40 bg-[#141414] px-3 py-0.5 text-xs font-black text-[#ccff00]">{o.badge}</span>
                )}
                <h3 className="text-lg font-extrabold">{o.name}</h3>
                <div className="mt-4">
                  {o.prefix && <span className="text-sm text-[#a3a3a3]">{o.prefix} </span>}
                  <span className="text-4xl font-black text-[#ccff00]">{o.price}</span>{" "}
                  <span className="font-bold text-[#a3a3a3]">{o.unit}</span>
                </div>
                <p className="mt-1 text-sm font-semibold text-[#ccff00]">{o.note}</p>
                <ul className="mt-5 flex-1 space-y-2.5 text-[15px] text-[#a3a3a3]">
                  {o.items.map((it) => (
                    <li key={it} className="flex gap-2">
                      <span className="text-[#ccff00]">✓</span>
                      <span>{it}</span>
                    </li>
                  ))}
                </ul>
                <WaButton href={wa(o.msg)} className="mt-6 w-full">{o.cta}</WaButton>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ */}
      <section id="faq" className="bg-[#0a0a0a] py-20">
        <div className="mx-auto max-w-3xl px-5">
          <SectionTitle title="أسئلة شائعة" />
          <div className="space-y-3 reveal">
            {faqs.map((f) => (
              <details key={f.q} className="group rounded-2xl border border-[#2a2a2a] bg-[#141414] p-5 open:border-[#ccff00]/35">
                <summary className="cursor-pointer list-none font-bold text-white marker:hidden">
                  {f.q}
                  <span className="float-left text-[#ccff00] transition group-open:rotate-45">+</span>
                </summary>
                <p className="mt-3 text-[15px] text-[#a3a3a3]">{f.a}</p>
              </details>
            ))}
          </div>
        </div>
      </section>

      {/* Final CTA */}
      <section className="relative overflow-hidden py-24">
        <div className="relative mx-auto max-w-3xl px-5 text-center">
          <h2 className="text-3xl font-black leading-snug md:text-4xl">واجد تولي المنصة ديالك بصح؟</h2>
          <p className="mt-4 text-lg text-[#a3a3a3]">صيفط لينا رسالة فواتساب، كنتافقو على العرض اللي يناسب خدمتك، وكنبداو.</p>
          <div className="mt-8">
            <WaButton href={WA_MAIN}>تواصل معانا فواتساب</WaButton>
          </div>
        </div>
      </section>

      <footer className="border-t border-[#2a2a2a] py-10">
        <div className="mx-auto max-w-6xl px-5 text-center text-sm text-[#a3a3a3]">
          <p className="text-base font-black text-white">Jemla <span className="text-[#ccff00]">COD</span></p>
          <p className="mt-2">
            واتساب:{" "}
            <a href="https://wa.me/212699659213" target="_blank" rel="noopener" dir="ltr" className="font-bold text-[#ccff00] hover:underline">
              +212 699-659213
            </a>{" "}
            · المتجر الحي:{" "}
            <a href="https://jemlaenligne.com" target="_blank" rel="noopener" className="font-bold text-[#a3a3a3] hover:underline">
              jemlaenligne.com
            </a>
          </p>
          <p className="mt-4 text-xs">
            3D template:{" "}
            <a href="https://github.com/Naresh-Khatri/3d-portfolio" target="_blank" rel="noopener" className="hover:underline">
              Naresh Khatri — 3d-portfolio
            </a>{" "}
            (MIT License)
          </p>
        </div>
      </footer>
      <Reveal />
    </div>
  );
}
