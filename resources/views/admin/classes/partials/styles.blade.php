
<style>
    .cl-page{width:100%;color:#52647b;font-family:inherit}
    .cl-page *{box-sizing:border-box}
    .cl-head{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:24px}
    .cl-head h2{font-size:22px;font-weight:800;color:#142f55;margin:0 0 5px}
    .cl-head p{font-size:12px;color:#8290a3;margin:0}
    .cl-card{background:#fff;border:1px solid #e8edf4;border-radius:13px;box-shadow:0 3px 15px rgba(20,47,85,.035);margin-bottom:20px;overflow:hidden}
    .cl-card-head{padding:17px 20px;border-bottom:1px solid #edf0f5;display:flex;justify-content:space-between;align-items:center;gap:12px}
    .cl-card-head h3{font-size:13px;font-weight:800;color:#142f55;margin:0 0 4px}
    .cl-card-head p{font-size:10px;color:#8290a3;margin:0}
    .cl-card-body{padding:20px}
    .cl-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 15px;border:1px solid transparent;border-radius:8px;background:#142f55;color:#fff;font-family:inherit;font-size:11px;font-weight:700;text-decoration:none;cursor:pointer;transition:.2s}
    .cl-btn:hover{background:#1e4775;color:#fff;transform:translateY(-1px)}
    .cl-btn-gold{background:#d6aa59;color:#102543}
    .cl-btn-gold:hover{background:#c69a48;color:#102543}
    .cl-btn-light{background:#fff;color:#52647b;border-color:#e3e9f0}
    .cl-btn-light:hover{background:#f5f7fb;color:#142f55}
    .cl-btn-danger{background:#fff;color:#c34444;border-color:#f0d5d5}
    .cl-btn-danger:hover{background:#fff0f0;color:#b52f2f}
    .cl-alert{padding:12px 15px;border-radius:9px;margin-bottom:17px;font-size:12px;font-weight:600}
    .cl-success{background:#eaf8f0;color:#218653;border:1px solid #c9ecd8}
    .cl-error{background:#fff0f0;color:#c34444;border:1px solid #f3d2d2}
    .cl-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px}
    .cl-field{margin-bottom:16px}
    .cl-field label{display:block;color:#52647b;font-size:11px;font-weight:700;margin-bottom:7px}
    .cl-field label .required{color:#d44}
    .cl-input,.cl-select,.cl-textarea{display:block;width:100%;padding:10px 12px;border:1px solid #e1e7ef;border-radius:8px;background:#fff;color:#24354d;font-family:inherit;font-size:12px;outline:none;transition:.2s}
    .cl-input,.cl-select{height:41px}
    .cl-textarea{min-height:100px;resize:vertical}
    .cl-input:focus,.cl-select:focus,.cl-textarea:focus{border-color:#315c89;box-shadow:0 0 0 3px rgba(49,92,137,.09)}
    .cl-help{font-size:10px;color:#929eae;margin-top:5px}
    .cl-invalid{font-size:10px;color:#c34444;margin-top:5px}
    .cl-check{display:flex;align-items:center;gap:9px;font-size:12px;color:#52647b;font-weight:600}
    .cl-check input{width:16px;height:16px;accent-color:#142f55}
    .cl-table-wrap{width:100%;overflow-x:auto}
    .cl-table{width:100%;border-collapse:collapse;min-width:650px}
    .cl-table th{padding:13px 15px;background:#f8fafd;color:#8290a3;text-align:left;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.4px;border-bottom:1px solid #e8edf4;white-space:nowrap}
    .cl-table td{padding:13px 15px;color:#52647b;font-size:11px;border-bottom:1px solid #f0f2f6;vertical-align:middle}
    .cl-table tbody tr:last-child td{border-bottom:0}
    .cl-table tbody tr:hover{background:#fafbfd}
    .cl-name{display:block;color:#142f55;font-size:12px;font-weight:800}
    .cl-muted{color:#8290a3;font-size:10px}
    .cl-pill{display:inline-flex;align-items:center;gap:5px;padding:5px 9px;border-radius:20px;font-size:10px;font-weight:700;background:#edf2f8;color:#315c89}
    .cl-pill-green{background:#eaf8f0;color:#218653}
    .cl-pill-red{background:#f0f2f5;color:#7d8795}
    .cl-actions{display:flex;gap:6px;flex-wrap:wrap}
    .cl-icon-btn{width:31px;height:31px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #e8edf4;border-radius:7px;background:#fff;color:#52647b;text-decoration:none;cursor:pointer}
    .cl-icon-btn:hover{background:#edf2f8;color:#142f55}
    .cl-empty{text-align:center;padding:45px 15px!important}
    .cl-empty i{display:block;font-size:35px;color:#c5ceda;margin-bottom:10px}
    .cl-empty strong{display:block;color:#142f55;font-size:13px;margin-bottom:5px}
    .cl-empty span{font-size:11px;color:#8290a3}
    .cl-stat-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-bottom:19px}
    .cl-stat{display:flex;align-items:center;gap:12px;padding:16px;background:#fff;border:1px solid #e8edf4;border-radius:12px}
    .cl-stat-icon{width:42px;height:42px;border-radius:10px;background:#edf2f8;color:#142f55;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
    .cl-stat-icon.gold{background:#fbf4e7;color:#bd8d3d}
    .cl-stat-icon.green{background:#eaf8f0;color:#218653}
    .cl-stat-label{font-size:10px;color:#8290a3;margin-bottom:4px}
    .cl-stat-value{font-size:20px;font-weight:800;color:#142f55}
    .cl-info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}
    .cl-info{padding:14px;background:#f8fafd;border:1px solid #edf0f5;border-radius:9px}
    .cl-info-label{font-size:10px;color:#8290a3;margin-bottom:5px}
    .cl-info-value{font-size:12px;font-weight:700;color:#142f55}
    .cl-pagination{padding:14px 18px;border-top:1px solid #edf0f5;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
    .cl-pagination nav>div:first-child{display:none}
    .cl-pagination nav>div:last-child span,.cl-pagination nav>div:last-child a{font-size:10px}
    .cl-form-footer{display:flex;justify-content:flex-end;gap:9px;flex-wrap:wrap;padding-top:15px;border-top:1px solid #edf0f5}
    .cl-back{display:inline-flex;align-items:center;gap:7px;color:#8290a3;text-decoration:none;font-size:11px;font-weight:600;margin-bottom:15px}
    .cl-back:hover{color:#142f55}
    @media(max-width:750px){.cl-grid,.cl-info-grid{grid-template-columns:1fr}.cl-stat-grid{grid-template-columns:1fr 1fr}}
    @media(max-width:500px){.cl-stat-grid{grid-template-columns:1fr}.cl-card-body{padding:15px}.cl-head .cl-btn{width:100%}}
</style>
