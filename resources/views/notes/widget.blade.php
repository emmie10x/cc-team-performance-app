{{-- Private Personal Notes Pad. Included once by layouts.app for authenticated pages. --}}
<div class="cp-notes" id="ccPersonalNotes" data-notes-root>
    <button
        type="button"
        class="cp-notes-launcher"
        id="cpNotesLauncher"
        aria-label="Open My Notes"
        aria-haspopup="dialog"
        aria-expanded="false"
        aria-controls="cpNotesPanel"
        title="My Notes"
    >
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M7 3.75h9.5L20 7.2v13.05H7z" />
            <path d="M16.5 3.75V7.5H20M4 6.5v13.75M10.5 11h6M10.5 14.5h6M10.5 18h4" />
        </svg>
        <span class="cp-notes-tooltip">My Notes</span>
    </button>

    <section
        class="cp-notes-panel"
        id="cpNotesPanel"
        role="dialog"
        aria-modal="false"
        aria-labelledby="cpNotesHeading"
        aria-hidden="true"
        hidden
    >
        <header class="cp-notes-header">
            <div class="cp-notes-heading-group">
                <span class="cp-notes-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 3.75h9.5L20 7.2v13.05H7z" />
                        <path d="M16.5 3.75V7.5H20M4 6.5v13.75M10.5 11h6M10.5 14.5h6M10.5 18h4" />
                    </svg>
                </span>
                <span>
                    <strong id="cpNotesHeading">My Notes</strong>
                    <small>Private notes · visible only to you</small>
                </span>
            </div>
            <button type="button" class="cp-notes-icon-button" id="cpNotesClose" aria-label="Close My Notes" title="Close">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </header>

        <div class="cp-notes-toolbar">
            <label class="cp-notes-search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.2 4.2"/></svg>
                <input type="search" id="cpNotesSearch" placeholder="Search your notes" autocomplete="off" aria-label="Search your notes">
            </label>
            <button type="button" class="cp-notes-new-button" id="cpNotesNew">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                <span>New note</span>
            </button>
        </div>

        <div class="cp-notes-list-wrap">
            <div class="cp-notes-list-heading">
                <span>Your notes</span>
                <span id="cpNotesCount">0</span>
            </div>
            <div class="cp-notes-list" id="cpNotesList" aria-live="polite">
                <div class="cp-notes-loading">Your private notes will appear here.</div>
            </div>
        </div>

        <div class="cp-notes-editor" id="cpNotesEditor">
            <input
                type="text"
                class="cp-notes-title-input"
                id="cpNotesTitle"
                maxlength="150"
                placeholder="Note title"
                aria-label="Note title"
                disabled
            >
            <textarea
                class="cp-notes-content-input"
                id="cpNotesContent"
                maxlength="100000"
                placeholder="Write something you want to remember…"
                aria-label="Note content"
                disabled
            ></textarea>
        </div>

        <footer class="cp-notes-footer">
            <div class="cp-notes-save-info">
                <span class="cp-notes-save-state" id="cpNotesSaveState" role="status" aria-live="polite">Your notes are private to this account.</span>
                <span class="cp-notes-updated" id="cpNotesUpdated"></span>
            </div>
            <div class="cp-notes-actions">
                <button type="button" class="cp-notes-delete-button" id="cpNotesDelete" disabled>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5M14 11v5"/></svg>
                    Delete
                </button>
                <button type="button" class="cp-notes-save-button" id="cpNotesSave" disabled>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.4 4.2L19 7"/></svg>
                    Save
                </button>
            </div>
        </footer>
    </section>
</div>

<style>
    .cp-notes,
    .cp-notes * { box-sizing: border-box; }

    .cp-notes-launcher {
        position: fixed;
        right: 24px;
        bottom: 88px;
        z-index: 9996;
        width: 48px;
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 50%;
        background: linear-gradient(145deg, #2456a4 0%, #173967 100%);
        color: #fff;
        box-shadow: 0 8px 22px rgba(21, 55, 103, .24), 0 2px 5px rgba(15,23,42,.12);
        cursor: pointer;
        transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
    }
    .cp-notes-launcher:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 27px rgba(21, 55, 103, .30), 0 3px 7px rgba(15,23,42,.13);
    }
    .cp-notes-launcher:focus-visible,
    .cp-notes-icon-button:focus-visible,
    .cp-notes-new-button:focus-visible,
    .cp-notes-list-item:focus-visible,
    .cp-notes-actions button:focus-visible {
        outline: 3px solid rgba(59,130,246,.28);
        outline-offset: 2px;
    }
    .cp-notes-launcher > svg { width: 22px; height: 22px; }
    .cp-notes-tooltip {
        position: absolute;
        right: 57px;
        top: 50%;
        transform: translate(4px,-50%);
        padding: 7px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        color: #24364f;
        box-shadow: 0 5px 16px rgba(15,23,42,.10);
        font-size: 11px;
        font-weight: 500;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity .16s ease, transform .16s ease;
    }
    .cp-notes-launcher:hover .cp-notes-tooltip,
    .cp-notes-launcher:focus-visible .cp-notes-tooltip {
        opacity: 1;
        transform: translate(0,-50%);
    }
    .cp-notes-panel {
        position: fixed;
        right: 24px;
        bottom: 148px;
        z-index: 9997;
        width: min(440px, calc(100vw - 32px));
        max-height: min(680px, calc(100vh - 180px));
        min-height: 420px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid #dce5f0;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 22px 60px rgba(15, 35, 67, .20), 0 4px 14px rgba(15,23,42,.08);
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px) scale(.985);
        transform-origin: bottom right;
        pointer-events: none;
        transition: opacity .18s ease, transform .18s ease, visibility .18s ease;
    }
    .cp-notes-panel[hidden] { display: none !important; }
    .cp-notes-panel.is-open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }
    .cp-notes-header {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 17px 14px;
        border-bottom: 1px solid #edf1f6;
        background: #fff;
    }
    .cp-notes-heading-group { display: flex; align-items: center; gap: 11px; min-width: 0; }
    .cp-notes-heading-icon {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
        border: 1px solid #d8e6fb;
        border-radius: 11px;
        background: #eff6ff;
        color: #2456a4;
    }
    .cp-notes-heading-icon svg { width: 20px; height: 20px; }
    .cp-notes-heading-group strong {
        display: block;
        color: #172b49;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.25;
    }
    .cp-notes-heading-group small {
        display: block;
        margin-top: 3px;
        color: #8492a6;
        font-size: 10px;
        font-weight: 400;
    }
    .cp-notes-icon-button {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: #728197;
        cursor: pointer;
    }
    .cp-notes-icon-button:hover { border-color: #e5eaf1; background: #f8fafc; color: #263b59; }
    .cp-notes-icon-button svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; }
    .cp-notes-toolbar {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 13px 16px 11px;
    }
    .cp-notes-search {
        min-width: 0;
        height: 39px;
        flex: 1 1 auto;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 10px;
        border: 1px solid #dfe7f1;
        border-radius: 9px;
        background: #fbfcfe;
        color: #8190a5;
    }
    .cp-notes-search:focus-within { border-color: #9bb7e6; background: #fff; box-shadow: 0 0 0 3px rgba(37,99,235,.07); }
    .cp-notes-search svg { width: 16px; height: 16px; flex: 0 0 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; }
    .cp-notes-search input {
        width: 100%;
        min-width: 0;
        border: 0;
        outline: 0;
        background: transparent;
        color: #26364d;
        font-size: 11px;
    }
    .cp-notes-search input::placeholder { color: #a0adbd; }
    .cp-notes-new-button {
        height: 39px;
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 0 11px;
        border: 1px solid #2456a4;
        border-radius: 9px;
        background: #2456a4;
        color: #fff;
        font-size: 10px;
        font-weight: 500;
        cursor: pointer;
        transition: background .16s ease, transform .16s ease;
    }
    .cp-notes-new-button:hover { background: #1d478b; transform: translateY(-1px); }
    .cp-notes-new-button:disabled { opacity: .6; cursor: wait; transform: none; }
    .cp-notes-new-button svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
    .cp-notes-list-wrap {
        flex: 0 0 auto;
        padding: 0 12px 9px;
        border-bottom: 1px solid #edf1f6;
    }
    .cp-notes-list-heading {
        display: flex;
        justify-content: space-between;
        padding: 0 5px 7px;
        color: #7b899d;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: .055em;
        text-transform: uppercase;
    }
    .cp-notes-list-heading span:last-child { color: #9aa6b6; font-weight: 500; }
    .cp-notes-list { max-height: 164px; overflow-y: auto; padding-right: 2px; }
    .cp-notes-list-item {
        width: 100%;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 9px 10px;
        border: 1px solid transparent;
        border-radius: 9px;
        background: transparent;
        color: #25364e;
        text-align: left;
        cursor: pointer;
        transition: background .14s ease, border-color .14s ease;
    }
    .cp-notes-list-item + .cp-notes-list-item { margin-top: 2px; }
    .cp-notes-list-item:hover { background: #f7f9fc; }
    .cp-notes-list-item.is-active { border-color: #dce8fa; background: #f0f6ff; }
    .cp-notes-item-icon { width: 17px; height: 17px; flex: 0 0 17px; margin-top: 1px; color: #5274a6; }
    .cp-notes-item-icon svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
    .cp-notes-item-copy { min-width: 0; flex: 1 1 auto; }
    .cp-notes-item-title {
        display: block;
        overflow: hidden;
        color: #283a54;
        font-size: 10px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cp-notes-item-preview {
        display: block;
        margin-top: 3px;
        overflow: hidden;
        color: #8794a7;
        font-size: 9px;
        font-weight: 400;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cp-notes-item-date { flex: 0 0 auto; padding-top: 1px; color: #97a3b3; font-size: 8px; white-space: nowrap; }
    .cp-notes-loading,
    .cp-notes-empty-list {
        padding: 18px 10px;
        color: #98a5b6;
        font-size: 10px;
        text-align: center;
    }
    .cp-notes-editor {
        min-height: 150px;
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        gap: 9px;
        padding: 13px 16px 10px;
        overflow: hidden;
    }
    .cp-notes-title-input {
        width: 100%;
        min-height: 38px;
        flex: 0 0 auto;
        padding: 8px 10px;
        border: 1px solid #dfe7f1;
        border-radius: 8px;
        outline: 0;
        background: #fff;
        color: #20334f;
        font-size: 11px;
        font-weight: 600;
    }
    .cp-notes-title-input:focus,
    .cp-notes-content-input:focus { border-color: #9bb7e6; box-shadow: 0 0 0 3px rgba(37,99,235,.06); }
    .cp-notes-content-input {
        width: 100%;
        min-height: 110px;
        flex: 1 1 auto;
        resize: none;
        padding: 11px 12px;
        border: 1px solid #dfe7f1;
        border-radius: 8px;
        outline: 0;
        background: #fff;
        color: #35465d;
        font-size: 11px;
        font-weight: 400;
        line-height: 1.65;
    }
    .cp-notes-title-input:disabled,
    .cp-notes-content-input:disabled { background: #f8fafc; cursor: default; }
    .cp-notes-title-input::placeholder,
    .cp-notes-content-input::placeholder { color: #a3afbe; }
    .cp-notes-footer {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 16px 14px;
        border-top: 1px solid #edf1f6;
        background: #fff;
    }
    .cp-notes-save-info { min-width: 0; display: flex; flex-direction: column; gap: 3px; }
    .cp-notes-save-state { overflow: hidden; color: #7d8ba0; font-size: 9px; text-overflow: ellipsis; white-space: nowrap; }
    .cp-notes-save-state.is-error { color: #c2413b; }
    .cp-notes-updated { overflow: hidden; color: #a2adbb; font-size: 8px; text-overflow: ellipsis; white-space: nowrap; }
    .cp-notes-actions { flex: 0 0 auto; display: flex; align-items: center; gap: 7px; }
    .cp-notes-actions button {
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0 10px;
        border: 1px solid #dfe6ef;
        border-radius: 8px;
        background: #fff;
        color: #53647c;
        font-size: 9px;
        font-weight: 500;
        cursor: pointer;
    }
    .cp-notes-actions button svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .cp-notes-actions button:hover:not(:disabled) { background: #f8fafc; border-color: #cbd5e1; }
    .cp-notes-actions .cp-notes-save-button { border-color: #2456a4; background: #2456a4; color: #fff; }
    .cp-notes-actions .cp-notes-save-button:hover:not(:disabled) { border-color: #1d478b; background: #1d478b; }
    .cp-notes-actions button:disabled { opacity: .45; cursor: not-allowed; }

    @media (max-width: 620px) {
        .cp-notes-launcher { right: 16px; bottom: 82px; width: 45px; height: 45px; }
        .cp-notes-panel {
            right: 10px;
            bottom: 138px;
            width: calc(100vw - 20px);
            max-height: min(680px, calc(100vh - 154px));
            min-height: 390px;
            border-radius: 14px;
        }
        .cp-notes-header { padding: 13px 13px 11px; }
        .cp-notes-toolbar { padding: 11px 12px 9px; }
        .cp-notes-list-wrap { padding-right: 9px; padding-left: 9px; }
        .cp-notes-editor { padding-right: 12px; padding-left: 12px; }
        .cp-notes-footer { align-items: flex-start; padding-right: 12px; padding-left: 12px; }
        .cp-notes-save-info { max-width: 48%; }
        .cp-notes-actions { gap: 5px; }
        .cp-notes-actions button { padding: 0 8px; }
        .cp-notes-tooltip { display: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        .cp-notes-launcher,
        .cp-notes-tooltip,
        .cp-notes-panel,
        .cp-notes-list-item,
        .cp-notes-new-button { transition: none !important; }
    }

/* ============================================================
   PERSONAL NOTES PAD — STABLE MULTI-NOTE LAYOUT
   Keep the note list independently scrollable, give the editor
   the remaining space, and keep Save/Delete visible at all times.
   ============================================================ */
.cp-notes-launcher {
    right: 22px !important;
    bottom: 18px !important;
}

.cp-notes-panel {
    right: 22px !important;
    bottom: 82px !important;
    width: min(540px, calc(100vw - 24px)) !important;
    height: min(640px, calc(100dvh - 110px)) !important;
    max-height: calc(100dvh - 110px) !important;
    min-height: min(480px, calc(100dvh - 110px)) !important;
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    grid-template-rows: auto auto minmax(150px, .9fr) minmax(200px, 1.3fr) auto !important;
    align-content: stretch !important;
    overflow: hidden !important;
}

.cp-notes-header,
.cp-notes-toolbar,
.cp-notes-footer {
    min-width: 0 !important;
}

.cp-notes-list-wrap {
    min-width: 0 !important;
    min-height: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    overflow: hidden !important;
    padding: 0 14px 9px !important;
}

.cp-notes-list-heading {
    flex: 0 0 auto !important;
    align-items: center !important;
    padding: 0 5px 8px !important;
}

.cp-notes-list {
    width: 100% !important;
    min-height: 0 !important;
    max-height: none !important;
    flex: 1 1 auto !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain !important;
    scrollbar-gutter: stable !important;
    padding: 1px 4px 2px 1px !important;
}

.cp-notes-list-item {
    min-height: 48px !important;
    align-items: center !important;
    gap: 11px !important;
    padding: 9px 11px !important;
    border: 1px solid transparent !important;
    border-radius: 10px !important;
}

.cp-notes-list-item + .cp-notes-list-item {
    margin-top: 3px !important;
}

.cp-notes-list-item.is-active {
    border-color: #d8e5f7 !important;
    background: #f1f6fd !important;
}

.cp-notes-item-title {
    font-size: 11px !important;
    line-height: 1.35 !important;
    font-weight: 600 !important;
}

.cp-notes-item-preview {
    margin-top: 4px !important;
    font-size: 10px !important;
    line-height: 1.35 !important;
}

.cp-notes-item-date {
    font-size: 9px !important;
}

.cp-notes-editor {
    min-width: 0 !important;
    min-height: 0 !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 10px !important;
    padding: 14px 16px 12px !important;
}

.cp-notes-title-input {
    min-height: 42px !important;
    height: 42px !important;
    flex: 0 0 42px !important;
    font-size: 12px !important;
    padding: 9px 12px !important;
}

.cp-notes-content-input {
    min-height: 0 !important;
    height: auto !important;
    flex: 1 1 auto !important;
    overflow-y: auto !important;
    resize: none !important;
    padding: 13px 14px !important;
    font-size: 12px !important;
    line-height: 1.65 !important;
    scrollbar-gutter: stable !important;
}

.cp-notes-footer {
    min-height: 66px !important;
    align-items: center !important;
    padding: 11px 16px 13px !important;
}

.cp-notes-save-info {
    max-width: calc(100% - 170px) !important;
}

.cp-notes-save-state {
    font-size: 10px !important;
}

.cp-notes-updated {
    font-size: 9px !important;
}

.cp-notes-actions button {
    height: 36px !important;
    min-width: 74px !important;
    padding: 0 11px !important;
    font-size: 10px !important;
}

/* Small screens use a near-full-screen sheet, so the editor and
   action footer never get cut off by the floating launcher. */
@media (max-width: 620px) {
    .cp-notes-launcher {
        right: 16px !important;
        bottom: 16px !important;
        width: 46px !important;
        height: 46px !important;
    }

    .cp-notes-panel {
        top: 8px !important;
        right: 8px !important;
        bottom: 8px !important;
        left: 8px !important;
        width: auto !important;
        height: auto !important;
        max-height: none !important;
        min-height: 0 !important;
        border-radius: 15px !important;
        grid-template-rows: auto auto minmax(105px, .78fr) minmax(155px, 1.22fr) auto !important;
    }

    .cp-notes.is-open .cp-notes-launcher {
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }

    .cp-notes-header {
        padding: 13px 14px 12px !important;
    }

    .cp-notes-toolbar {
        padding: 11px 12px 10px !important;
        gap: 8px !important;
    }

    .cp-notes-new-button {
        padding: 0 10px !important;
        white-space: nowrap !important;
    }

    .cp-notes-list-wrap {
        padding: 0 10px 8px !important;
    }

    .cp-notes-editor {
        padding: 12px 12px 10px !important;
    }

    .cp-notes-footer {
        min-height: 64px !important;
        padding: 9px 12px 11px !important;
        gap: 8px !important;
    }

    .cp-notes-save-info {
        max-width: calc(100% - 156px) !important;
    }

    .cp-notes-actions {
        gap: 5px !important;
    }

    .cp-notes-actions button {
        min-width: 68px !important;
        padding: 0 8px !important;
    }
}

@media (max-height: 520px) and (min-width: 621px) {
    .cp-notes-panel {
        bottom: 12px !important;
        height: calc(100dvh - 24px) !important;
        max-height: calc(100dvh - 24px) !important;
        min-height: 0 !important;
        grid-template-rows: auto auto minmax(90px, .7fr) minmax(125px, 1.3fr) auto !important;
    }
    .cp-notes-launcher { bottom: 14px !important; }
}



/* ============================================================
   NOTES PANEL — RESPONSIVE HEIGHT + VISIBLE INNER SCROLLBARS
   Keep the drawer within the viewport and keep its action footer
   visible at normal desktop zoom. Long note lists and note content
   scroll inside their own areas rather than clipping the footer.
   ============================================================ */
@media (min-width: 621px) {
    .cp-notes-panel {
        bottom: 82px !important;
        height: min(720px, calc(100vh - 104px)) !important;
        height: min(720px, calc(100dvh - 104px)) !important;
        max-height: min(720px, calc(100dvh - 104px)) !important;
        min-height: min(460px, calc(100dvh - 104px)) !important;
        grid-template-rows: auto auto minmax(105px, .72fr) minmax(155px, 1.28fr) auto !important;
        overflow: hidden !important;
    }

    .cp-notes-header,
    .cp-notes-toolbar,
    .cp-notes-footer {
        min-width: 0 !important;
    }

    .cp-notes-list-wrap {
        min-height: 0 !important;
        overflow: hidden !important;
    }

    .cp-notes-list {
        min-height: 0 !important;
        max-height: none !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        overscroll-behavior: contain !important;
        scrollbar-width: thin;
        scrollbar-color: #9aadc8 #f1f5f9;
    }

    .cp-notes-editor {
        min-height: 0 !important;
        overflow: hidden !important;
    }

    .cp-notes-content-input {
        min-height: 0 !important;
        max-height: none !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        overscroll-behavior: contain !important;
        scrollbar-width: thin;
        scrollbar-color: #9aadc8 #f1f5f9;
    }

    .cp-notes-footer {
        min-height: 64px !important;
        flex-shrink: 0 !important;
    }

    .cp-notes-list::-webkit-scrollbar,
    .cp-notes-content-input::-webkit-scrollbar {
        width: 8px;
    }

    .cp-notes-list::-webkit-scrollbar-track,
    .cp-notes-content-input::-webkit-scrollbar-track {
        border-radius: 8px;
        background: #f1f5f9;
    }

    .cp-notes-list::-webkit-scrollbar-thumb,
    .cp-notes-content-input::-webkit-scrollbar-thumb {
        border: 2px solid #f1f5f9;
        border-radius: 8px;
        background: #9aadc8;
    }

    .cp-notes-list::-webkit-scrollbar-thumb:hover,
    .cp-notes-content-input::-webkit-scrollbar-thumb:hover {
        background: #7188a8;
    }
}

/* On shorter desktop windows, reduce the minimum scroll regions so the
   title, editor, and Save/Delete controls remain reachable together. */
@media (min-width: 621px) and (max-height: 620px) {
    .cp-notes-panel {
        bottom: 12px !important;
        height: calc(100dvh - 24px) !important;
        max-height: calc(100dvh - 24px) !important;
        min-height: 0 !important;
        grid-template-rows: auto auto minmax(76px, .68fr) minmax(112px, 1.32fr) auto !important;
    }

    .cp-notes-footer {
        min-height: 58px !important;
        padding-top: 8px !important;
        padding-bottom: 8px !important;
    }
}

</style>

<script>
(function () {
    'use strict';

    const root = document.getElementById('ccPersonalNotes');
    if (!root || root.dataset.initialized === 'true') return;
    root.dataset.initialized = 'true';

    const launcher = root.querySelector('#cpNotesLauncher');
    const panel = root.querySelector('#cpNotesPanel');
    const closeButton = root.querySelector('#cpNotesClose');
    const searchInput = root.querySelector('#cpNotesSearch');
    const newButton = root.querySelector('#cpNotesNew');
    const listElement = root.querySelector('#cpNotesList');
    const countElement = root.querySelector('#cpNotesCount');
    const titleInput = root.querySelector('#cpNotesTitle');
    const contentInput = root.querySelector('#cpNotesContent');
    const statusElement = root.querySelector('#cpNotesSaveState');
    const updatedElement = root.querySelector('#cpNotesUpdated');
    const saveButton = root.querySelector('#cpNotesSave');
    const deleteButton = root.querySelector('#cpNotesDelete');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const endpoints = {
        index: @json(route('my-notes.index')),
        store: @json(route('my-notes.store')),
        update: @json(route('my-notes.update', ['note' => '__NOTE_ID__'])),
        destroy: @json(route('my-notes.destroy', ['note' => '__NOTE_ID__']))
    };

    let notes = [];
    let activeNoteId = null;
    let loaded = false;
    let panelOpen = false;
    let closeTimer = null;
    let autosaveTimer = null;
    let pendingSnapshot = null;
    let saveInFlight = null;
    let isCreating = false;
    let isLoading = false;

    function setStatus(message, isError) {
        statusElement.textContent = message;
        statusElement.classList.toggle('is-error', Boolean(isError));
    }

    async function api(url, method, body) {
        const options = {
            method: method || 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            }
        };

        if (body !== undefined) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        const response = await fetch(url, options);
        let data = {};
        try { data = await response.json(); } catch (error) { /* handled below */ }

        if (response.status === 401 || response.status === 419) {
            throw new Error('Your session has expired. Refresh the page and sign in again.');
        }
        if (!response.ok) {
            const validationMessage = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : '';
            throw new Error(validationMessage || data.message || 'Could not save your note. Please try again.');
        }
        return data;
    }

    function activeNote() {
        return notes.find(function (note) { return Number(note.id) === Number(activeNoteId); }) || null;
    }

    function formatDate(value, includeTime) {
        if (!value) return '';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';
        const options = includeTime
            ? { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }
            : { day: '2-digit', month: 'short' };
        return new Intl.DateTimeFormat(undefined, options).format(date);
    }

    function sortNotes() {
        notes.sort(function (a, b) {
            return new Date(b.updated_at || b.created_at || 0) - new Date(a.updated_at || a.created_at || 0);
        });
    }

    function renderList() {
        const query = searchInput.value.trim().toLocaleLowerCase();
        const filtered = notes.filter(function (note) {
            return !query
                || String(note.title || '').toLocaleLowerCase().includes(query)
                || String(note.content || '').toLocaleLowerCase().includes(query);
        });

        countElement.textContent = String(notes.length);
        listElement.replaceChildren();

        if (filtered.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'cp-notes-empty-list';
            empty.textContent = query ? 'No notes match your search.' : 'No notes yet. Create your first note.';
            listElement.appendChild(empty);
            return;
        }

        filtered.forEach(function (note) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'cp-notes-list-item' + (Number(note.id) === Number(activeNoteId) ? ' is-active' : '');
            button.setAttribute('data-note-id', String(note.id));
            button.setAttribute('aria-current', Number(note.id) === Number(activeNoteId) ? 'true' : 'false');

            const icon = document.createElement('span');
            icon.className = 'cp-notes-item-icon';
            icon.setAttribute('aria-hidden', 'true');
            icon.innerHTML = '<svg viewBox="0 0 24 24"><path d="M6 3.75h9.5L19 7.2v13.05H6z"/><path d="M15.5 3.75V7.5H19M9 11h7M9 14.5h7M9 18h4"/></svg>';

            const copy = document.createElement('span');
            copy.className = 'cp-notes-item-copy';
            const heading = document.createElement('span');
            heading.className = 'cp-notes-item-title';
            heading.textContent = note.title || 'Untitled note';
            const preview = document.createElement('span');
            preview.className = 'cp-notes-item-preview';
            const plainText = String(note.content || '').replace(/\s+/g, ' ').trim();
            preview.textContent = plainText || 'No additional text';
            copy.append(heading, preview);

            const date = document.createElement('span');
            date.className = 'cp-notes-item-date';
            date.textContent = formatDate(note.updated_at || note.created_at, false);

            button.append(icon, copy, date);
            button.addEventListener('click', function () { selectNote(note.id); });
            listElement.appendChild(button);
        });
    }

    function renderEditor(note) {
        const hasNote = Boolean(note);
        titleInput.disabled = !hasNote;
        contentInput.disabled = !hasNote;
        saveButton.disabled = !hasNote;
        deleteButton.disabled = !hasNote;

        if (!hasNote) {
            titleInput.value = '';
            contentInput.value = '';
            titleInput.placeholder = 'Select or create a note';
            contentInput.placeholder = 'Your private note will open here.';
            updatedElement.textContent = '';
            setStatus('Your notes are private to this account.');
            return;
        }

        titleInput.placeholder = 'Note title';
        contentInput.placeholder = 'Write something you want to remember…';
        titleInput.value = note.title || '';
        contentInput.value = note.content || '';
        updatedElement.textContent = note.updated_at
            ? 'Last updated ' + formatDate(note.updated_at, true)
            : 'Not saved yet';
        setStatus('Saved to your private notebook.');
    }

    function snapshotEditor() {
        if (!activeNoteId) return null;
        return {
            id: Number(activeNoteId),
            title: titleInput.value.trim() || 'Untitled note',
            content: contentInput.value
        };
    }

    function scheduleSave() {
        const note = activeNote();
        if (!note) return;

        note.title = titleInput.value.trim() || 'Untitled note';
        note.content = contentInput.value;
        pendingSnapshot = snapshotEditor();
        setStatus('Unsaved changes');
        renderList();

        window.clearTimeout(autosaveTimer);
        autosaveTimer = window.setTimeout(function () {
            flushPendingSave();
        }, 700);
    }

    async function flushPendingSave() {
        window.clearTimeout(autosaveTimer);
        autosaveTimer = null;

        if (saveInFlight) {
            try {
                await saveInFlight;
            } catch (error) {
                // A newer pending edit, if present, is still allowed to save below.
            }

            if (pendingSnapshot) {
                return flushPendingSave();
            }
            return;
        }

        if (!pendingSnapshot) return;

        const snapshot = pendingSnapshot;
        pendingSnapshot = null;
        setStatus('Saving…');

        const url = endpoints.update.replace('__NOTE_ID__', encodeURIComponent(snapshot.id));
        saveInFlight = api(url, 'PATCH', {
            title: snapshot.title,
            content: snapshot.content
        });

        let saveError = null;
        try {
            const data = await saveInFlight;
            const saved = data.note;
            const index = notes.findIndex(function (item) { return Number(item.id) === Number(saved.id); });
            if (index >= 0) notes[index] = saved;
            sortNotes();

            if (Number(activeNoteId) === Number(saved.id)) {
                const currentMatchesSnapshot = titleInput.value.trim() === snapshot.title
                    && contentInput.value === snapshot.content;
                if (currentMatchesSnapshot) {
                    updatedElement.textContent = 'Last updated ' + formatDate(saved.updated_at, true);
                    setStatus('All changes saved');
                }
                renderList();
            }
        } catch (error) {
            saveError = error;
        } finally {
            saveInFlight = null;
        }

        if (pendingSnapshot) {
            // Save the latest edit typed while the previous request was in flight.
            // The newest snapshot supersedes the older failed snapshot for this note.
            return flushPendingSave();
        }

        if (saveError) {
            pendingSnapshot = snapshot;
            setStatus(saveError.message || 'Could not save. Please retry.', true);
            throw saveError;
        }
    }

    async function selectNote(noteId) {
        if (Number(noteId) === Number(activeNoteId)) return;
        try {
            await flushPendingSave();
            activeNoteId = Number(noteId);
            renderEditor(activeNote());
            renderList();
        } catch (error) {
            // Keep the current note selected until its pending changes are saved.
        }
    }

    async function loadNotes() {
        isLoading = true;
        newButton.disabled = true;
        setStatus('Loading your private notes…');
        try {
            const data = await api(endpoints.index, 'GET');
            notes = Array.isArray(data.notes) ? data.notes : [];
            sortNotes();
            loaded = true;

            const preferred = notes.find(function (note) { return Number(note.id) === Number(activeNoteId); }) || notes[0] || null;
            activeNoteId = preferred ? Number(preferred.id) : null;
            renderList();
            renderEditor(preferred);
        } finally {
            isLoading = false;
            if (!isCreating) newButton.disabled = false;
        }
    }

    async function createNote() {
        if (isCreating || isLoading) return;
        isCreating = true;
        newButton.disabled = true;
        try {
            await flushPendingSave();
            const data = await api(endpoints.store, 'POST', {
                title: 'Untitled note',
                content: ''
            });
            notes.unshift(data.note);
            sortNotes();
            activeNoteId = Number(data.note.id);
            renderList();
            renderEditor(data.note);
            titleInput.focus();
            titleInput.select();
        } catch (error) {
            setStatus(error.message || 'Could not create a note.', true);
        } finally {
            isCreating = false;
            newButton.disabled = false;
        }
    }

    async function deleteCurrentNote() {
        const note = activeNote();
        if (!note) return;

        const confirmed = window.confirm('Delete "' + (note.title || 'Untitled note') + '"? This cannot be undone.');
        if (!confirmed) return;

        deleteButton.disabled = true;
        try {
            await flushPendingSave();
            const url = endpoints.destroy.replace('__NOTE_ID__', encodeURIComponent(note.id));
            await api(url, 'DELETE');
            notes = notes.filter(function (item) { return Number(item.id) !== Number(note.id); });
            activeNoteId = notes.length ? Number(notes[0].id) : null;
            renderEditor(activeNote());
            renderList();
        } catch (error) {
            setStatus(error.message || 'Could not delete this note.', true);
            deleteButton.disabled = false;
        }
    }

    async function openPanel() {
        window.clearTimeout(closeTimer);
        panel.hidden = false;
        panel.setAttribute('aria-hidden', 'false');
        launcher.setAttribute('aria-expanded', 'true');
        root.classList.add('is-open');
        panelOpen = true;
        window.requestAnimationFrame(function () { panel.classList.add('is-open'); });

        try {
            await flushPendingSave();
            await loadNotes();
        } catch (error) {
            setStatus(error.message || 'Could not load your notes.', true);
            if (!loaded) {
                listElement.innerHTML = '<div class="cp-notes-empty-list">Your notes could not be loaded. Refresh and try again.</div>';
            }
        }
    }

    async function closePanel() {
        if (!panelOpen) return;
        try {
            await flushPendingSave();
        } catch (error) {
            // Keep the panel open so the user can retry a failed save.
            return;
        }
        panelOpen = false;
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        launcher.setAttribute('aria-expanded', 'false');
        root.classList.remove('is-open');
        closeTimer = window.setTimeout(function () {
            if (!panelOpen) panel.hidden = true;
        }, 190);
    }

    launcher.addEventListener('click', function () {
        if (panelOpen) closePanel();
        else openPanel();
    });
    closeButton.addEventListener('click', closePanel);
    newButton.addEventListener('click', createNote);
    deleteButton.addEventListener('click', deleteCurrentNote);
    saveButton.addEventListener('click', async function () {
        const note = activeNote();
        if (!note || saveButton.disabled) return;

        // Manual Save must send the current editor contents even when autosave
        // has already cleared pendingSnapshot during its 700 ms debounce.
        const manualSnapshot = snapshotEditor();
        if (!manualSnapshot) return;

        pendingSnapshot = manualSnapshot;
        saveButton.disabled = true;
        setStatus('Saving note…');

        try {
            await flushPendingSave();

            if (!pendingSnapshot) {
                const savedNote = activeNote();
                if (savedNote && savedNote.updated_at) {
                    updatedElement.textContent = 'Last updated ' + formatDate(savedNote.updated_at, true);
                }
                setStatus('All changes saved');
            }
        } catch (error) {
            setStatus(error.message || 'Could not save. Please retry.', true);
        } finally {
            saveButton.disabled = !activeNote();
        }
    });
    titleInput.addEventListener('input', scheduleSave);
    contentInput.addEventListener('input', scheduleSave);
    searchInput.addEventListener('input', renderList);

    document.addEventListener('pointerdown', function (event) {
        if (panelOpen && !root.contains(event.target)) closePanel();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && panelOpen) {
            closePanel();
            launcher.focus();
        }
    });
})();
</script>
