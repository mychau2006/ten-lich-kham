<style>
    .ql-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 28px 12px 40px;
        color: #17345d;
    }

    .ql-page * {
        box-sizing: border-box;
    }

    .ql-topbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .ql-title h1 {
        margin: 0 0 7px;
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -.4px;
        color: #17345d;
    }

    .ql-title p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .ql-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.3;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .15s, border-color .15s, color .15s;
    }

    .ql-btn-primary {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .ql-btn-primary:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #fff;
    }

    .ql-btn-edit {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .ql-btn-edit:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .ql-btn-cancel {
        border-color: #dbe3ee;
        background: #fff;
        color: #475569;
    }

    .ql-btn-cancel:hover {
        background: #f8fafc;
    }

    .ql-panel {
        width: 100%;
        margin-bottom: 22px;
        overflow: hidden;
        border: 1px solid #e2eaf4;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(35, 61, 96, .04);
    }

    .ql-form-panel {
        padding: 24px;
    }

    .ql-panel-title {
        margin: 0;
        font-size: 18px;
        font-weight: 750;
        color: #17345d;
    }

    .ql-panel-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .ql-form {
        display: grid;
        grid-template-columns:
            minmax(150px, .75fr)
            minmax(200px, 1fr)
            minmax(220px, 1.4fr)
            auto;
        align-items: end;
        gap: 14px;
        margin-top: 22px;
    }

    .ql-field {
        min-width: 0;
    }

    .ql-field label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .ql-field input,
    .ql-field textarea {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #d7e1ee;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #17345d;
        font-family: inherit;
        font-size: 13px;
        transition: border-color .15s, box-shadow .15s;
    }

    .ql-field input:focus,
    .ql-field textarea:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .ql-field textarea {
        resize: vertical;
    }

    .ql-submit {
        display: flex;
        align-items: flex-end;
    }

    .ql-alert {
        margin-bottom: 18px;
        padding: 12px 15px;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        background: #f0fdf4;
        color: #166534;
        font-size: 14px;
        line-height: 1.6;
    }

    .ql-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #991b1b;
    }

    .ql-list-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 22px 24px;
    }

    .ql-count {
        padding: 8px 12px;
        border: 1px solid #dbeafe;
        border-radius: 9px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 13px;
        white-space: nowrap;
    }

    .ql-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .ql-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ql-table th {
        padding: 14px 20px;
        border-top: 1px solid #edf1f6;
        border-bottom: 1px solid #e2eaf4;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .04em;
        text-align: left;
        white-space: nowrap;
    }

    .ql-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #edf1f6;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
        vertical-align: middle;
    }

    .ql-table tbody tr {
        transition: background .15s;
    }

    .ql-table tbody tr:hover td {
        background: #f8fbff;
    }

    .ql-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .ql-code {
        color: #17345d !important;
        font-weight: 750;
        white-space: nowrap;
    }

    .ql-name {
        color: #17345d !important;
        font-weight: 700;
    }

    .ql-description {
        min-width: 180px;
        max-width: 480px;
        overflow-wrap: anywhere;
    }

    .ql-empty {
        padding: 36px 20px !important;
        color: #64748b !important;
        text-align: center;
    }

    .ql-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 17px 22px;
        border-top: 1px solid #edf1f6;
    }

    .ql-pagination p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
    }

    .ql-pages {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .ql-page-link,
    .ql-page-current,
    .ql-page-disabled {
        display: inline-flex;
        min-width: 35px;
        height: 35px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid #dbe3ee;
        border-radius: 8px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        text-decoration: none;
        transition: background .15s, color .15s;
    }

    .ql-page-link:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .ql-page-current {
        border-color: #2563eb;
        background: #2563eb;
        color: #fff;
    }

    .ql-page-disabled {
        background: #f8fafc;
        color: #cbd5e1;
    }

    /* Hộp thoại sửa chuyên khoa */
    .ql-modal {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15, 23, 42, .5);
    }

    .ql-modal.show {
        display: flex;
    }

    .ql-modal-box {
        width: 100%;
        max-width: 560px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 25px;
        border: 1px solid #e2eaf4;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 20px 60px rgba(15, 23, 42, .18);
    }

    .ql-modal-box h2 {
        margin: 0 0 7px;
        color: #17345d;
        font-size: 20px;
        font-weight: 750;
    }

    .ql-modal-box > p {
        margin: 0 0 20px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .ql-modal-form {
        display: grid;
        gap: 15px;
    }

    .ql-modal-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }

    @media (max-width: 1100px) {
        .ql-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ql-submit {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .ql-page {
            padding: 20px 4px 28px;
        }

        .ql-title h1 {
            font-size: 24px;
        }

        .ql-form-panel {
            padding: 18px;
        }

        .ql-form {
            grid-template-columns: 1fr;
        }

        .ql-submit {
            grid-column: auto;
        }

        .ql-submit .ql-btn {
            width: 100%;
        }

        .ql-list-heading {
            padding: 18px;
        }

        .ql-table th,
        .ql-table td {
            padding: 12px 14px;
        }

        .ql-pagination {
            flex-direction: column;
            align-items: center;
        }

        .ql-modal-box {
            padding: 20px;
        }
    }

    /* ---- Bổ sung cho trang phòng khám và thuốc ---- */
    .ql-form.ql-form-thuoc {
        grid-template-columns:
            minmax(120px, .7fr)
            minmax(180px, 1.2fr)
            minmax(110px, .6fr)
            minmax(180px, 1fr)
            auto;
    }

    .ql-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 12px;
        padding: 0 24px 20px;
    }

    .ql-filter .ql-field {
        flex: 1 1 200px;
    }

    .ql-filter .ql-field select,
    .ql-field select {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #d7e1ee;
        border-radius: 9px;
        background: #fff;
        color: #17345d;
        font-family: inherit;
        font-size: 13px;
    }

    .ql-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .ql-badge-on {
        background: #f0fdf4;
        color: #166534;
    }

    .ql-badge-off {
        background: #f1f5f9;
        color: #64748b;
    }

    .ql-btn-warn {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .ql-btn-warn:hover {
        background: #fef3c7;
        color: #92400e;
    }

    .ql-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
    }

    @media (max-width: 1100px) {
        .ql-form.ql-form-thuoc {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .ql-form.ql-form-thuoc {
            grid-template-columns: 1fr;
        }

        .ql-filter {
            padding: 0 18px 18px;
        }
    }
</style>
