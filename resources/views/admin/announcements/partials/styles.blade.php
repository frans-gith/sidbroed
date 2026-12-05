
<style>
    .info-page { width:100%; color:#26384d; font-family:'DM Sans',sans-serif; }
    .info-heading { display:flex; justify-content:space-between; align-items:flex-start; gap:15px; flex-wrap:wrap; margin-bottom:22px; }
    .info-heading h2 { margin:0 0 6px; color:#14243b; font-size:23px; font-weight:800; }
    .info-heading p { margin:0; color:#8793a3; font-size:12px; }
    .info-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 15px; border:0; border-radius:9px; text-decoration:none; font-size:12px; font-weight:700; cursor:pointer; transition:.2s; }
    .info-primary { color:#fff; background:#203f63; }
    .info-primary:hover { color:#fff; background:#14243b; }
    .info-light { color:#526174; background:#eef1f5; }
    .info-light:hover { color:#203f63; background:#e2e8ef; }
    .info-danger { color:#fff; background:#c94b4b; }
    .info-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; margin-bottom:20px; }
    .info-stat { display:flex; align-items:center; gap:13px; padding:18px; background:#fff; border:1px solid #edf0f4; border-radius:13px; }
    .info-stat-icon { display:flex; align-items:center; justify-content:center; width:43px; height:43px; flex:0 0 43px; border-radius:12px; color:#203f63; background:#edf2f8; font-size:17px; }
    .info-stat-icon.green { color:#23845b; background:#e8f6ef; }
    .info-stat-icon.gold { color:#9a762e; background:#faf3e3; }
    .info-stat small { display:block; color:#8793a3; font-size:11px; }
    .info-stat strong { display:block; margin-top:3px; color:#14243b; font-size:20px; font-weight:800; }
    .info-card { overflow:hidden; background:#fff; border:1px solid #edf0f4; border-radius:14px; box-shadow:0 4px 16px rgba(20,36,59,.035); }
    .info-card-head { padding:18px 20px; border-bottom:1px solid #edf0f4; }
    .info-card-head h3 { margin:0; color:#203f63; font-size:14px; font-weight:800; }
    .info-card-head p { margin:4px 0 0; color:#8793a3; font-size:11px; }
    .info-table-wrap { overflow-x:auto; }
    .info-table { width:100%; min-width:760px; border-collapse:collapse; }
    .info-table th { padding:13px 16px; color:#8290a2; background:#fafbfd; font-size:10px; letter-spacing:.5px; text-align:left; text-transform:uppercase; white-space:nowrap; }
    .info-table td { padding:15px 16px; border-top:1px solid #f0f2f5; color:#526174; font-size:12px; vertical-align:middle; }
    .info-table tr:hover td { background:#fbfcfe; }
    .info-title { color:#203f63; font-size:13px; font-weight:800; }
    .info-muted { display:block; margin-top:4px; color:#929dad; font-size:10px; }
    .info-badge { display:inline-flex; padding:5px 9px; border-radius:30px; font-size:10px; font-weight:800; white-space:nowrap; }
    .info-published { color:#218052; background:#e8f6ef; }
    .info-draft { color:#788596; background:#eef1f5; }
    .info-actions { display:flex; align-items:center; gap:6px; }
    .info-icon-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border:0; border-radius:8px; color:#526174; background:#eef1f5; text-decoration:none; cursor:pointer; }
    .info-icon-btn:hover { color:#203f63; background:#e2e8ef; }
    .info-icon-btn.green { color:#218052; background:#e8f6ef; }
    .info-icon-btn.red { color:#c94b4b; background:#fff0f0; }
    .info-alert { display:flex; gap:9px; padding:12px 15px; margin-bottom:16px; border-radius:9px; font-size:12px; font-weight:600; }
    .info-success { color:#20764e; background:#eaf7f0; border:1px solid #ccebd9; }
    .info-error { color:#a83c3c; background:#fff0f0; border:1px solid #f4d0d0; }
    .info-empty { padding:42px 15px; color:#8793a3; text-align:center; }
    .info-empty i { display:block; margin-bottom:12px; color:#c2ccd8; font-size:32px; }
    .info-empty strong { display:block; margin-bottom:5px; color:#526174; }
    .info-pagination { padding:16px 20px; border-top:1px solid #edf0f4; }
    .info-form { max-width:900px; padding:24px; background:#fff; border:1px solid #edf0f4; border-radius:14px; }
    .info-back { display:inline-flex; gap:8px; margin-bottom:17px; color:#64748b; text-decoration:none; font-size:12px; font-weight:700; }
    .info-form-head { padding-bottom:17px; margin-bottom:20px; border-bottom:1px solid #edf0f4; }
    .info-form-head h3 { margin:0 0 5px; color:#203f63; font-size:16px; font-weight:800; }
    .info-form-head p { margin:0; color:#8793a3; font-size:11px; }
    .info-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:17px; }
    .info-field { margin-bottom:17px; }
    .info-field.full { grid-column:1/-1; }
    .info-field label { display:block; margin-bottom:7px; color:#34465d; font-size:12px; font-weight:800; }
    .info-input { width:100%; min-height:42px; padding:10px 12px; border:1px solid #dfe5ec; border-radius:8px; outline:none; color:#26384d; background:#fff; font:13px 'DM Sans',sans-serif; }
    .info-input:focus { border-color:#55799e; box-shadow:0 0 0 3px rgba(49,92,121,.09); }
    .info-input.is-invalid { border-color:#c94b4b; }
    .info-hint { display:block; margin-top:6px; color:#929dad; font-size:10px; }
    .info-field-error { display:block; margin-top:5px; color:#c34242; font-size:10px; }
    .info-check { display:flex; align-items:flex-start; gap:10px; padding:14px; background:#fafbfd; border:1px solid #e7eaf0; border-radius:10px; }
    .info-check input { margin-top:3px; accent-color:#203f63; }
    .info-check strong { display:block; color:#34465d; font-size:12px; }
    .info-check small { display:block; margin-top:4px; color:#8793a3; font-size:10px; }
    .info-footer { display:flex; justify-content:flex-end; gap:9px; padding-top:18px; margin-top:20px; border-top:1px solid #edf0f4; }
    @media(max-width:700px) { .info-stats { grid-template-columns:1fr; } .info-grid { grid-template-columns:1fr; gap:0; } .info-field.full { grid-column:auto; } .info-form { padding:17px; } .info-heading h2 { font-size:20px; } }
</style>
