<?php
// Texts, photos and buttons of the Montana Telegram bot (@Montanatraderbot): the Lord of
// Chart AI trading bot, in Persian and English. Edit the texts here; a caption with a photo can be
// at most 1024 characters. Photos live in bot/img/. Video messages are added from
// Telegram itself (send a video message to the bot from the admin account, then pick
// where it goes). The previous copy-trade bot is kept in archive/telegram-bot-copytrade,
// the Persian mentorship texts in archive/telegram-bot-mentorship-fa.
//
// Each user gets the texts of one language ('fa' or 'en' below); the keys at the top
// are shared. A language block can override a shared key, like channel_url.

return [
  // Setup only accepts a token of this bot.
  'bot_username' => 'Montanatraderbot',
  // The analysis channel. This invite link is only used by the bot, so joins from
  // the bot can be counted apart from joins from the site.
  'channel_url' => 'https://t.me/+1c5ycCZE6_I5NTdk',
  // Seconds between the messages of the teacher intro.
  'step_delay' => 3,

  // ---------- Persian: the Lord of Chart AI trading bot, the same flow as the English
  // one (users who started the bot before the English version, Telegram app in Persian,
  // or a start link ending in ?start=fa). The old Persian mentorship texts are in
  // archive/telegram-bot-mentorship-fa. ----------
  'fa' => [
    // Lord of Chart channel: the button at the end of the sign-up.
    'channel_url' => 'https://t.me/+Wdv39t-7LFc1OWVk',
    'results_url' => 'https://www.myfxbook.com/members/Montanatrader/montanagold/12274497',
    'support_url' => 'https://t.me/Montanatraderr',

    // Shown in Telegram before someone presses Start (max 512 characters).
    'description' => "🤔 چرا بیشتر معامله‌گرها هر روز ضرر می‌کنند…\n\n…اما بانک‌ها و موسسات مالی هر روز سود می‌برند؟ 🏦💰\n\nپشت این ماجرا رازی هست که می‌خواهیم با شما در میان بگذاریم 🔐\n\n👇 دکمه «استارت» را بزنید تا نشانتان بدهیم",
    // The bot's "About" line on its profile (max 120 characters).
    'short_description' => '🏦 بانک‌ها می‌برند، معامله‌گرها می‌بازند. 🤫 دلیلش و راه‌حل Lord of Chart 🤖 را اینجا ببینید 👇',
    'commands' => [
      'start' => 'منوی اصلی',
      'howto' => 'چطور شروع کنم؟',
      'support' => 'سوال و پشتیبانی',
    ],

    'start' => [
      // The Lord of Chart motion with Persian captions and a Persian voiceover.
      'photo' => 'lord-of-chart-intro-fa.mp4',
      'text' => "🚨 سرمایه شما همین حالا در خطر است\n\n📉 بیشتر معامله‌گرها ضرر می‌کنند و هیچ‌وقت نمی‌فهمند چرا.\n\n🎬 این ویدیو را تا انتها ببینید تا بدانید Lord of Chart 🤖👑 چطور بازی را به نفع شما برمی‌گرداند 📈\n\n👇👇👇",
      'menu_delay' => 25,
      'menu_text' => "🔥 آماده‌اید Lord of Chart 🤖 به‌جای شما معامله کند؟\n\nاز دکمه‌های زیر انتخاب کنید 👇",
    ],

    // One-off sends of the welcome (motion video and caption, then the menu 20 seconds
    // later) to everyone who ever started the bot, at or after 'at' (see campaign_tick).
    'campaigns' => [
      'welcome-fa-1' => ['at' => '2026-12-04 16:00:00 UTC'],
      'welcome-fa-2' => ['at' => '2026-12-05 16:00:00 UTC'],  // 8 PM Dubai time
    ],

    // Sent once to each user, 'delay' seconds after their first /start.
    'later' => [
      'delay' => 120,
      // Member messages sent as one album, then the text with the Myfxbook button.
      'album' => ['member-msg-1.jpg', 'member-msg-2.jpg', 'member-msg-3.jpg', 'member-msg-4.jpg', 'member-msg-5.jpg', 'member-msg-6.jpg', 'member-msg-7.jpg'],
      'text' => "🔍 ما مثل استادهای اینستاگرامی نیستیم.\n\nعملکرد ما کاملاً شفاف است: نتایج همه‌ی ربات‌های ما به‌صورت عمومی در Myfxbook ثبت می‌شود و هر کسی می‌تواند تک‌تک معاملات را ببیند.\n\n👇 عملکرد واقعی را خودتان بررسی کنید",
      'button' => ['text' => '📊 مشاهده عملکرد در Myfxbook', 'url_key' => 'results_url'],
    ],

    'menu' => [
      'results' => '📈 نتایج',
      'howto' => '🚀 چطور شروع کنم؟',
      'support' => '💬 سوال و پشتیبانی',
    ],
    'signup_button' => '🚀 می‌خواهم شروع کنم',
    'menu_button' => '🔙 منوی اصلی',
    // No language button, like the English side.
    'lang_button' => '',

    'sections' => [
      'results' => [
        // Messages from members (cropped chats with no names), sent as one album before the text.
        'album' => ['member-msg-1.jpg', 'member-msg-2.jpg', 'member-msg-3.jpg', 'member-msg-4.jpg', 'member-msg-5.jpg', 'member-msg-6.jpg', 'member-msg-7.jpg'],
        'text' => "📈 نتایج\n\n💬 در تصاویر بالا بخشی از پیام‌های اعضا را می‌بینید.\n\nهدف ما سود پایدار است: معامله‌ی منظم و قانون‌مند، نه بردهای شانسی و یک‌باره.\n\n✅ نتایج ربات به‌صورت عمومی در Myfxbook منتشر می‌شود؛ سایتی مستقل که حساب‌های معاملاتی را تأیید می‌کند. پس خودتان می‌توانید تک‌تک معاملات را بررسی کنید.\n\n⚠️ معامله در بازارهای مالی ریسک دارد و نتایج گذشته تضمینی برای آینده نیست.",
        'button' => ['text' => '📊 مشاهده نتایج در Myfxbook', 'url_key' => 'results_url'],
      ],
      'howto' => ['signup' => true],
      'support' => [
        'text' => "💬 سوال و پشتیبانی\n\nدرباره ربات هوش مصنوعی، حسابتان یا نتایج سوالی دارید؟ به تیم پشتیبانی پیام بدهید تا شخصاً پاسخ شما را بدهیم 👇",
        'button' => ['text' => '💬 پیام به پشتیبانی', 'url_key' => 'support_url'],
        'link' => 'support_url',
      ],
    ],

    'signup' => [
      'campaign' => 'ai-bot-fa',
      'admin_title' => 'ثبت‌نام ربات AI (فارسی) از ربات',
      'photo' => 'lord-of-chart-knight.jpg',
      'intro' => "⚔️ شروع کار با Lord of Chart 👑\n\nفقط ۳ سوال کوتاه 👇",
      'steps' => ['name', 'email', 'phone'],
      'ask_name' => "۱ از ۳: نام و نام خانوادگی خود را بنویسید ✍️",
      'ask_email' => "۲ از ۳: ایمیل خود را بنویسید 📧",
      'ask_phone' => "۳ از ۳: شماره موبایل خود را بنویسید (مثل ۰۹۱۲۳۴۵۶۷۸۹) یا دکمه‌ی زیر را بزنید 📱",
      'phone_button' => '📱 ارسال شماره من',
      'bad_name' => "لطفاً نام خود را درست بنویسید، مثل «علی رضایی».",
      'bad_email' => "این ایمیل درست به نظر نمی‌رسد. لطفاً مثل name@gmail.com بنویسید.",
      'bad_phone' => "شماره موبایل درست نیست. لطفاً مثل ۰۹۱۲۳۴۵۶۷۸۹ بنویسید.",
      'duplicate' => "✅ شما قبلاً با این شماره ثبت‌نام کرده‌اید. همکاران ما به‌زودی با شما تماس می‌گیرند.",
      'done' => "✅ ثبت‌نام شما انجام شد 🎉\n\nهمکاران ما به‌زودی با شما تماس می‌گیرند 📞",
      'done_channel' => "📢 حالا عضو کانال Lord of Chart شوید تا سیگنال‌های هوش مصنوعی را دریافت کنید 👇",
      'channel_button' => '📢 عضویت در کانال',
    ],

    'fallback' => "از دکمه‌های زیر انتخاب کنید 👇",
  ],

  // ---------- English: the AI trading bot, for the international ads (everyone whose
  // Telegram app isn't in Persian, a start link ending in ?start=en, or who pressed
  // "English") ----------
  'en' => [
    // Lord of Chart channel: the button at the end of the sign-up.
    'channel_url' => 'https://t.me/+Wdv39t-7LFc1OWVk',
    // Public Myfxbook page of the bot: shown as a button under "Results" once filled in.
    'results_url' => 'https://www.myfxbook.com/members/Montanatrader/montanagold/12274497',
    // Support account, like https://t.me/MontanaSupport: shown under "Questions and support".
    'support_url' => 'https://t.me/Montanatraderr',

    // Shown in Telegram before someone presses Start (max 512 characters).
    'description' => "🤫 Why do ordinary traders lose money every single day…\n\n…while the banks get richer every single day? 🏦💰\n\nThere's a secret behind it, and I'm going to tell you 🔐\n\n👇 Press START and I'll show you",
    // The bot's "About" line on its profile (max 120 characters).
    'short_description' => '🏦 Banks win. Traders lose. Every day. 🤫 Find out why, and how Lord of Chart 🤖 flips the game 👇',
    'commands' => [
      'start' => 'Main menu',
      'howto' => 'How to start',
      'support' => 'Questions and support',
    ],

    'start' => [
      // The Lord of Chart motion video. The menu follows on its own message menu_delay seconds later.
      'photo' => 'lord-of-chart-intro.mp4',
      'text' => "🚨🚨 Your WHOLE capital is at risk right now 😱💸\n\n📉 Most traders lose money and never find out why 🤯\n\n🎬 Watch this video till the end 👀 and see how Lord of Chart 🤖👑 flips the game for you 📈💰🔥\n\n👇👇👇",
      'menu_delay' => 25,
      'menu_text' => "🔥 Ready to let Lord of Chart 🤖 trade for you? 💰\n\nChoose from the buttons below 👇",
    ],

    'menu' => [
      'results' => '📈 Results',
      'howto' => '🚀 How to start',
      'support' => '💬 Questions and support',
    ],
    'signup_button' => "🚀 I want to start",
    'menu_button' => '🔙 Main menu',
    // No language button for English users: they never see that a Persian version exists.
    'lang_button' => '',

    'sections' => [
      'results' => [
        'photo' => 'ai-results.jpg',
        'text' => "📈 Results\n\nWe aim for consistent profits: steady, rule-based trading, not lucky one-off wins.\n\n✅ The bot's results are public on Myfxbook, an independent site that verifies trading accounts, so you can check every trade yourself.\n\n⚠️ Trading carries risk, and past results don't guarantee future results.",
        'button' => ['text' => '📊 See the results on Myfxbook', 'url_key' => 'results_url'],
      ],
      // Goes straight into the sign-up (the knight poster, then the first question).
      'howto' => ['signup' => true],
      'support' => [
        'text' => "💬 Questions and support\n\nHave a question about the AI bot, your account or the results? Message our support team and we'll answer you personally 👇",
        'button' => ['text' => '💬 Message support', 'url_key' => 'support_url'],
        // The menu button opens the support account directly.
        'link' => 'support_url',
      ],
    ],

    'signup' => [
      'campaign' => 'ai-bot',
      'admin_title' => 'ثبت‌نام ربات AI (انگلیسی) از ربات',
      'photo' => 'lord-of-chart-knight.jpg',
      'intro' => "⚔️ Let's get you started with Lord of Chart 👑\n\nJust 3 quick questions 👇",
      'steps' => ['name', 'email', 'phone'],
      'ask_name' => "1 of 3: Write your full name ✍️",
      'ask_email' => "2 of 3: Write your email address 📧",
      'ask_phone' => "3 of 3: Write your WhatsApp or mobile number with the country code (like +234 803 123 4567), or press the button below 📱",
      'phone_button' => '📱 Share my number',
      'bad_name' => "Please write your name properly, like \"John Okafor\".",
      'bad_email' => "That email doesn't look right. Write it like name@gmail.com",
      'bad_phone' => "That number doesn't look right. Write it with the country code, like +234 803 123 4567.",
      'duplicate' => "✅ You've already registered with this number. Our team will contact you soon.",
      'done' => "✅ You're in! 🎉\n\nOur team will contact you soon 📞",
      'done_channel' => "📢 Now join the Lord of Chart channel to get the AI signals 👇",
      'channel_button' => '📢 Join the channel',
    ],

    'fallback' => "Choose from the buttons below 👇",
  ],

];
