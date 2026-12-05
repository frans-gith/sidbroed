
<style>
    .ay-page {
        width: 100%;
        color: #26384d;
        font-family: 'DM Sans', sans-serif;
    }

    .ay-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .ay-heading h2 {
        margin: 0 0 6px;
        color: #14243b;
        font-size: 24px;
        font-weight: 800;
    }

    .ay-heading p {
        margin: 0;
        color: #8290a2;
        font-size: 13px;
    }

    .ay-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border: 0;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .ay-btn-primary {
        color: #fff;
        background: #203f63;
    }

    .ay-btn-primary:hover {
        color: #fff;
        background: #14243b;
        transform: translateY(-1px);
    }

    .ay-btn-gold {
        color: #26384d;
        background: #e8d3a5;
    }

    .ay-btn-gold:hover {
        color: #14243b;
        background: #d9bc7d;
    }

    .ay-btn-light {
        color: #526174;
        background: #eef1f5;
    }

    .ay-btn-light:hover {
        color: #203f63;
        background: #e2e8ef;
    }

    .ay-btn-danger {
        color: #fff;
        background: #c94b4b;
    }

    .ay-btn-danger:hover {
        color: #fff;
        background: #a93636;
    }

    .ay-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .ay-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 15px;
        box-shadow: 0 4px 16px rgba(20, 36, 59, .035);
    }

    .ay-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 13px;
        color: #203f63;
        background: #edf2f8;
        font-size: 18px;
    }

    .ay-stat-icon.gold {
        color: #9a762e;
        background: #faf3e3;
    }

    .ay-stat-icon.green {
        color: #23845b;
        background: #e8f6ef;
    }

    .ay-stat small {
        display: block;
        margin-bottom: 4px;
        color: #8793a3;
        font-size: 11px;
        font-weight: 600;
    }

    .ay-stat strong {
        display: block;
        color: #14243b;
        font-size: 20px;
        font-weight: 800;
    }

    .ay-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 15px;
        box-shadow: 0 4px 16px rgba(20, 36, 59, .035);
    }

    .ay-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f4;
    }

    .ay-card-header h3 {
        margin: 0;
        color: #203f63;
        font-size: 15px;
        font-weight: 800;
    }

    .ay-card-header p {
        margin: 4px 0 0;
        color: #8a96a5;
        font-size: 12px;
    }

    .ay-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .ay-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .ay-table th {
        padding: 14px 18px;
        color: #8290a2;
        background: #fafbfd;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .6px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .ay-table td {
        padding: 16px 18px;
        color: #526174;
        border-top: 1px solid #f0f2f5;
        font-size: 12px;
        vertical-align: middle;
    }

    .ay-table tbody tr:hover {
        background: #fbfcfe;
    }

    .ay-year-name {
        color: #203f63;
        font-size: 14px;
        font-weight: 800;
    }

    .ay-date {
        color: #657386;
        white-space: nowrap;
    }

    .ay-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .ay-badge-active {
        color: #218052;
        background: #e8f6ef;
    }

    .ay-badge-inactive {
        color: #788596;
        background: #eef1f5;
    }

    .ay-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .ay-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 33px;
        height: 33px;
        border: 0;
        border-radius: 8px;
        color: #526174;
        background: #eef1f5;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .ay-icon-btn:hover {
        color: #203f63;
        background: #e2e8ef;
    }

    .ay-icon-btn.activate {
        color: #218052;
        background: #e8f6ef;
    }

    .ay-icon-btn.delete {
        color: #c94b4b;
        background: #fff0f0;
    }

    .ay-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
    }

    .ay-alert-success {
        color: #20764e;
        background: #eaf7f0;
        border: 1px solid #ccebd9;
    }

    .ay-alert-error {
        color: #a83c3c;
        background: #fff0f0;
        border: 1px solid #f4d0d0;
    }

    .ay-alert ul {
        margin: 5px 0 0;
        padding-left: 18px;
    }

    .ay-empty {
        padding: 48px 20px;
        color: #8793a3;
        text-align: center;
    }

    .ay-empty i {
        display: block;
        margin-bottom: 13px;
        color: #c2ccd8;
        font-size: 35px;
    }

    .ay-empty strong {
        display: block;
        margin-bottom: 5px;
        color: #526174;
        font-size: 14px;
    }

    .ay-pagination {
        padding: 17px 20px;
        border-top: 1px solid #edf0f4;
    }

    .ay-form-card {
        max-width: 850px;
        padding: 25px;
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 15px;
        box-shadow: 0 4px 16px rgba(20, 36, 59, .035);
    }

    .ay-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .ay-back:hover {
        color: #203f63;
    }

    .ay-form-title {
        margin-bottom: 23px;
        padding-bottom: 18px;
        border-bottom: 1px solid #edf0f4;
    }

    .ay-form-title h3 {
        margin: 0 0 5px;
        color: #203f63;
        font-size: 17px;
        font-weight: 800;
    }

    .ay-form-title p {
        margin: 0;
        color: #8793a3;
        font-size: 12px;
    }

    .ay-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .ay-field {
        margin-bottom: 19px;
    }

    .ay-field.full {
        grid-column: 1 / -1;
    }

    .ay-field label {
        display: block;
        margin-bottom: 8px;
        color: #34465d;
        font-size: 12px;
        font-weight: 800;
    }

    .ay-required {
        color: #d34e4e;
    }

    .ay-input {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #dfe5ec;
        border-radius: 9px;
        outline: none;
        color: #26384d;
        background: #fff;
        font-family: inherit;
        font-size: 13px;
        transition: .2s;
    }

    .ay-input:focus {
        border-color: #55799e;
        box-shadow: 0 0 0 3px rgba(49, 92, 121, .09);
    }

    .ay-input.is-invalid {
        border-color: #d34e4e;
    }

    .ay-hint {
        display: block;
        margin-top: 7px;
        color: #929dad;
        font-size: 11px;
    }

    .ay-error {
        display: block;
        margin-top: 6px;
        color: #c34242;
        font-size: 11px;
    }

    .ay-active-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        border: 1px solid #e7eaf0;
        border-radius: 11px;
        background: #fafbfd;
    }

    .ay-active-option input {
        width: 17px;
        height: 17px;
        margin-top: 2px;
        accent-color: #203f63;
        cursor: pointer;
    }

    .ay-active-option strong {
        display: block;
        margin-bottom: 4px;
        color: #34465d;
        font-size: 12px;
    }

    .ay-active-option small {
        display: block;
        color: #8793a3;
        font-size: 11px;
        line-height: 1.5;
    }

    .ay-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #edf0f4;
    }

    @media (max-width: 700px) {
        .ay-stats {
            grid-template-columns: 1fr;
        }

        .ay-form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .ay-field.full {
            grid-column: auto;
        }

        .ay-heading h2 {
            font-size: 20px;
        }

        .ay-form-card {
            padding: 18px;
        }
    }
</style>
