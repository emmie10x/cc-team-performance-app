<style>
    .support-page { width:100%; max-width:1500px; margin:0 auto; color:#172033; }
    /* Page heading aligned with the existing My QA Reports / dashboard heading style. */
    .support-hero { display:flex; align-items:flex-start; justify-content:space-between; gap:18px; padding:0; margin:0 0 24px; border:0; border-radius:0; color:#172033; background:transparent; box-shadow:none; }
    .support-hero .eyebrow { margin:0 0 7px; color:#64748b; font-size:11px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .support-hero h1 { margin:0; color:#172033; font-size:clamp(25px,3vw,32px); line-height:1.2; font-weight:800; letter-spacing:-.035em; }
    .support-hero p { margin:9px 0 0; max-width:720px; color:#64748b; font-size:13px; line-height:1.6; }
    .support-grid { display:grid; grid-template-columns:minmax(280px,.85fr) minmax(0,1.15fr); gap:18px; align-items:start; }
    .support-card { min-width:0; padding:21px; border:1px solid #e4eaf5; border-radius:16px; background:#fff; box-shadow:0 5px 18px rgba(15,23,42,.035); }
    .support-card h2 { margin:0 0 5px; color:#10234f; font-size:17px; font-weight:750; }
    .support-muted { color:#64748b; font-size:12px; line-height:1.6; }
    .support-field { display:block; margin-top:15px; }
    .support-field label { display:block; margin-bottom:7px; color:#334155; font-size:12px; font-weight:700; }
    .support-field input,.support-field select,.support-field textarea { display:block; width:100%; min-height:43px; padding:10px 12px; border:1px solid #d7e0ee; border-radius:10px; outline:none; color:#172554; background:#fff; font:inherit; font-size:13px; }
    .support-field textarea { min-height:128px; resize:vertical; }
    .support-field input:focus,.support-field select:focus,.support-field textarea:focus { border-color:#6095f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
    .support-primary { display:inline-flex; align-items:center; justify-content:center; gap:8px; margin-top:17px; padding:11px 17px; border:0; border-radius:10px; color:#fff; background:#2563eb; font-size:13px; font-weight:750; text-decoration:none; cursor:pointer; }
    .support-primary:hover { background:#1d4ed8; }
    .support-alert { margin-bottom:16px; padding:12px 15px; border:1px solid #bbf7d0; border-radius:11px; color:#166534; background:#f0fdf4; font-size:13px; }
    .support-error { margin:5px 0 0; color:#b91c1c; font-size:11px; }
    .support-table-wrap { overflow-x:auto; }
    .support-table { width:100%; border-collapse:collapse; font-size:12px; }
    .support-table th { padding:11px 10px; color:#64748b; background:#f8fafc; font-size:10px; font-weight:800; letter-spacing:.08em; text-align:left; text-transform:uppercase; white-space:nowrap; }
    .support-table td { padding:13px 10px; border-top:1px solid #edf1f7; color:#334155; vertical-align:top; }
    .support-table td strong { color:#172554; font-weight:700; }
    .support-status { display:inline-flex; align-items:center; padding:5px 9px; border-radius:999px; color:#1e40af; background:#eff6ff; font-size:10px; font-weight:800; text-transform:capitalize; white-space:nowrap; }
    .support-status.pending { color:#92400e; background:#fef3c7; }
    .support-status.acknowledged { color:#1d4ed8; background:#dbeafe; }
    .support-status.contacted { color:#6d28d9; background:#ede9fe; }
    .support-status.resolved { color:#166534; background:#dcfce7; }
    .support-empty { padding:25px 16px; border:1px dashed #d7e0ee; border-radius:12px; color:#64748b; text-align:center; font-size:13px; }
    .support-person-list { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    .support-person { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:15px; border:1px solid #e4eaf5; border-radius:13px; background:#fff; }
    .support-person-meta { display:flex; align-items:center; gap:11px; min-width:0; }
    .support-avatar { display:grid; width:39px; height:39px; flex:0 0 39px; place-items:center; border:1px solid #bfdbfe; border-radius:12px; color:#1d4ed8; background:#eff6ff; font-size:14px; font-weight:800; }
    .support-person-name { overflow:hidden; color:#172554; font-size:13px; font-weight:750; text-overflow:ellipsis; white-space:nowrap; }
    .support-person-role { margin-top:3px; color:#64748b; font-size:11px; }
    .support-open { flex:0 0 auto; padding:8px 11px; border:1px solid #bfdbfe; border-radius:9px; color:#1d4ed8; background:#eff6ff; font-size:11px; font-weight:750; text-decoration:none; cursor:pointer; }
    .support-open:hover { background:#dbeafe; }
    .support-chat-shell { overflow:hidden; border:1px solid #e4eaf5; border-radius:16px; background:#fff; box-shadow:0 5px 18px rgba(15,23,42,.035); }
    .support-chat-header { display:flex; align-items:center; gap:12px; padding:17px 20px; border-bottom:1px solid #e9eef6; }
    .support-chat-header h2 { margin:0; color:#172554; font-size:15px; font-weight:750; }
    .support-chat-messages { display:flex; flex-direction:column; gap:12px; min-height:300px; max-height:58vh; overflow-y:auto; padding:20px; background:#f8fbff; }
    .support-message { display:flex; flex-direction:column; max-width:min(78%,620px); align-self:flex-start; }
    .support-message.mine { align-self:flex-end; }
    .support-message-meta { margin:0 8px 5px; color:#64748b; font-size:10px; }
    .support-message-bubble { padding:10px 13px; border:1px solid #e2e8f0; border-radius:13px 13px 13px 4px; color:#1e293b; background:#fff; font-size:13px; line-height:1.6; overflow-wrap:anywhere; white-space:pre-wrap; }
    .support-message.mine .support-message-bubble { border-color:#bfdbfe; border-radius:13px 13px 4px 13px; color:#17356f; background:#eaf2ff; }
    .support-chat-compose { display:flex; gap:10px; align-items:flex-end; padding:14px; border-top:1px solid #e9eef6; }
    .support-chat-compose textarea { flex:1; min-height:44px; max-height:130px; padding:11px 12px; border:1px solid #d7e0ee; border-radius:10px; outline:none; resize:vertical; font:inherit; font-size:13px; }
    .support-chat-compose textarea:focus { border-color:#6095f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
    .support-chat-hint { padding:0 18px 13px; color:#64748b; font-size:10px; }
    .support-back { display:inline-flex; margin-bottom:12px; color:#2563eb; font-size:12px; font-weight:700; text-decoration:none; }
    .support-pagination { margin-top:14px; }
    @media(max-width:900px) { .support-grid { grid-template-columns:1fr; } }
    @media(max-width:680px) { .support-hero { padding:0; margin-bottom:20px; } .support-card { padding:16px; } .support-person-list { grid-template-columns:1fr; } .support-message { max-width:90%; } .support-table th,.support-table td { padding:10px 8px; } }

    .support-card-heading-row { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; margin-bottom:14px; }
    .support-chat-filters { display:flex; flex-wrap:wrap; gap:8px; margin:16px 0 18px; }
    .support-filter { display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border:1px solid #dbe4f2; border-radius:999px; color:#52647f; background:#fff; font-size:12px; font-weight:700; text-decoration:none; }
    .support-filter span { display:inline-flex; align-items:center; justify-content:center; min-width:19px; height:19px; padding:0 5px; border-radius:999px; color:#52647f; background:#f1f5f9; font-size:10px; }
    .support-filter.active { border-color:#bfdbfe; color:#1d4ed8; background:#eff6ff; }
    .support-filter.active span { color:#fff; background:#2563eb; }
    .support-conversation-list { display:flex; flex-direction:column; gap:9px; }
    .support-conversation-row { display:flex; align-items:center; justify-content:space-between; gap:14px; padding:13px 14px; border:1px solid #e4eaf5; border-radius:13px; background:#fff; }
    .support-conversation-row.is-unread { border-color:#bfd5fb; background:#f8fbff; }
    .support-conversation-main { display:flex; align-items:center; gap:11px; min-width:0; flex:1; text-decoration:none; }
    .support-conversation-copy { min-width:0; }
    .support-conversation-title { display:flex; flex-wrap:wrap; align-items:center; gap:8px; }
    .support-conversation-title .support-person-name { max-width:340px; }
    .support-conversation-actions { display:flex; align-items:center; gap:8px; flex:0 0 auto; }
    .support-unread-pill,.support-read-pill { display:inline-flex; align-items:center; gap:5px; padding:3px 7px; border-radius:999px; font-size:10px; font-weight:800; }
    .support-unread-pill { color:#1d4ed8; background:#dbeafe; }
    .support-unread-pill span { width:6px; height:6px; border-radius:50%; background:#2563eb; }
    .support-read-pill { color:#64748b; background:#f1f5f9; }
    .support-star-indicator { color:#e0a100; font-size:15px; line-height:1; }
    .support-star-button { display:inline-grid; width:36px; height:36px; place-items:center; border:1px solid #dbe4f2; border-radius:10px; color:#64748b; background:#fff; font-size:22px; line-height:1; cursor:pointer; }
    .support-star-button:hover,.support-star-button.is-starred { border-color:#f5d77b; color:#b77900; background:#fffbeb; }
    .support-chat-star-form { margin-left:auto; }
    @media(max-width:680px) { .support-conversation-row { align-items:flex-start; flex-wrap:wrap; } .support-conversation-actions { width:100%; justify-content:flex-end; } .support-conversation-title .support-person-name { max-width:220px; } }

</style>
