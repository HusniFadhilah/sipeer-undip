<x-app-layout :title="__('admin.admin_dashboard')">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        .adb-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .adb-title h2 {
            font-size: 1.35rem;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 5px;
        }

        .adb-title p {
            font-size: .86rem;
            color: #64748b;
            margin: 0;
        }

        .adb-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .adb-year-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .adb-filter-field {
            align-items: center;
            display: flex;
            gap: 8px;
            min-width: 0;
        }

        .adb-filter-field .adb-year-label {
            white-space: nowrap;
        }

        .adb-year-label {
            font-size: .8rem;
            font-weight: 700;
            color: #475569;
        }

        .adb-year-select {
            min-width: 96px;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: .82rem;
            color: #1e293b;
            background: #fff;
            outline: none;
            cursor: pointer;
        }

        .adb-year-select:focus {
            border-color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .12);
        }

        .adb-export {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 38px;
            padding: 8px 14px;
            border-radius: 8px;
            background: #F37021;
            color: #fff;
            font-size: .82rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(243, 112, 33, .25);
            transition: background .15s, transform .15s;
        }

        .adb-export:hover {
            background: #d45f10;
            transform: translateY(-1px);
        }

        .adb-kpi-main {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .adb-kpi-mini {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .adb-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            padding: 22px;
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 8px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .08);
        }

        .adb-kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .18);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: auto;
        }

        .adb-kpi-icon svg {
            width: 24px;
            height: 24px;
        }

        .adb-kpi-bg-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 104px;
            height: 104px;
            color: rgba(255, 255, 255, .18);
            pointer-events: none;
        }

        .adb-kpi-value {
            position: relative;
            z-index: 1;
            font-size: 2.25rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }

        .adb-kpi-label {
            position: relative;
            z-index: 1;
            font-size: .78rem;
            color: rgba(255, 255, 255, .82);
            font-weight: 700;
            line-height: 1.35;
        }

        .adb-mini-card {
            position: relative;
            overflow: hidden;
            background: #fff;
            border-radius: 8px;
            padding: 18px 20px;
            min-height: 96px;
            border: 1px solid #e5e9f0;
            border-top: 3px solid transparent;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .07);
        }

        .adb-mini-value {
            position: relative;
            z-index: 1;
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1;
        }

        .adb-mini-label {
            position: relative;
            z-index: 1;
            font-size: .74rem;
            color: #64748b;
            font-weight: 700;
            margin-top: 7px;
        }

        .adb-mini-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 54px;
            height: 54px;
            opacity: .09;
        }

        .adb-chart-row {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(300px, .9fr);
            gap: 16px;
            margin-bottom: 18px;
            min-width: 0;
        }

        .adb-panel {
            background: #fff;
            border: 1px solid #e5e9f0;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .06);
            overflow: hidden;
            min-width: 0;
        }

        .adb-panel:has(.adb-icon-select) {
            overflow: visible;
            position: relative;
            z-index: 20;
        }

        .adb-panel:has(.adb-icon-select.open) {
            z-index: 1400;
        }

        .adb-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 18px;
            border-bottom: 1px solid #eef2f7;
            position: relative;
            z-index: 1200;
        }

        .adb-panel-title {
            font-size: .95rem;
            font-weight: 800;
            color: #1e293b;
        }

        .adb-panel-body {
            padding: 18px;
            min-width: 0;
        }

        .faculty-chart-body {
            max-width: 100%;
        }

        .faculty-chart-scroll {
            max-width: 100%;
            overflow-x: auto;
            overscroll-behavior-inline: contain;
            -webkit-overflow-scrolling: touch;
        }

        .faculty-chart-stage {
            height: 300px;
            min-width: 0;
            position: relative;
            width: 100%;
        }

        .faculty-chart-stage canvas {
            display: block;
            max-width: none;
        }

        .adb-chart-head {
            align-items: flex-start;
        }

        .adb-chart-controls {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .adb-chart-controls--compact {
            flex-wrap: nowrap;
            gap: 6px;
        }

        .adb-chart-controls--compact .adb-chart-control {
            flex: 0 0 auto;
        }

        .adb-chart-controls--compact .adb-icon-btn {
            width: 34px;
            height: 34px;
        }

        .adb-chart-control {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .adb-chart-control label {
            font-size: .68rem;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .adb-chart-select {
            min-width: 112px;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            background: #fff;
            color: #1e293b;
            font-size: .76rem;
            font-weight: 600;
            padding: 6px 28px 6px 9px;
            outline: none;
        }

        .adb-chart-select:focus {
            border-color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .1);
        }

        .adb-native-select {
            display: none;
        }

        .adb-icon-select {
            position: relative;
            display: inline-flex;
            z-index: 1;
        }

        .adb-icon-select.open {
            z-index: 1300;
        }

        .adb-icon-btn {
            width: 38px;
            height: 38px;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            background: #fff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all .15s;
        }

        .adb-icon-btn:hover,
        .adb-icon-select.open .adb-icon-btn {
            border-color: #F37021;
            color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .1);
        }

        .adb-icon-btn svg {
            width: 17px;
            height: 17px;
        }

        .adb-icon-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 6px);
            z-index: 1300;
            min-width: 150px;
            padding: 6px;
            border: 1px solid #e5e9f0;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(15, 23, 42, .14);
            display: none;
        }

        .adb-icon-select.open .adb-icon-menu {
            display: block;
        }

        .adb-icon-select.menu-align-right .adb-icon-menu {
            left: auto;
            right: 0;
        }

        .adb-icon-option {
            width: 100%;
            border: 0;
            background: transparent;
            border-radius: 7px;
            padding: 8px 9px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            font-size: .76rem;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
        }

        .adb-icon-option:hover,
        .adb-icon-option.active {
            background: #fff7f0;
            color: #F37021;
        }

        .adb-icon-option svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .adb-legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            font-size: .78rem;
            font-weight: 700;
            color: #475569;
        }

        .adb-legend span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .adb-swatch {
            width: 11px;
            height: 11px;
            border-radius: 3px;
            display: inline-block;
        }

        .adb-table-wrap {
            padding: 0 18px 18px;
            overflow-x: auto;
        }

        .fac-name {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 240px;
        }

        .fac-chip {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #fff4ec;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .64rem;
            font-weight: 800;
            color: #F37021;
            flex-shrink: 0;
        }

        .fac-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .fac-title {
            font-weight: 700;
            font-size: .82rem;
            color: #1e293b;
            line-height: 1.25;
        }

        .fac-code {
            font-size: .68rem;
            color: #94a3b8;
            font-weight: 700;
        }

        .metric-cell {
            text-align: center;
            font-weight: 800;
        }

        .progress-cell {
            min-width: 150px;
        }

        .progress-meta {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
            font-size: .7rem;
            color: #64748b;
            font-weight: 700;
        }

        .progress-track {
            height: 7px;
            border-radius: 99px;
            background: #f1f5f9;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 99px;
            background: #16a34a;
        }

        .adb-table .badge {
            padding: 4px 10px;
            font-size: .7rem;
        }

        .adb-table .btn {
            white-space: nowrap;
        }

        .dt-container {
            color: #334155;
            font-size: .8rem;
        }

        .dt-container .dt-layout-row {
            margin: 12px 0;
        }

        .dt-container .dt-search input,
        .dt-container .dt-length select,
        .dt-column-filter {
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            padding: 7px 10px;
            font-size: .78rem;
            color: #1e293b;
            background: #fff;
            outline: none;
        }

        .dt-container .dt-search input:focus,
        .dt-container .dt-length select:focus,
        .dt-column-filter:focus {
            border-color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .1);
        }

        table.dataTable.adb-table>thead>tr>th {
            background: #f8fafc;
            color: #64748b;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            border-bottom: 1px solid #e5e9f0;
        }

        table.dataTable.adb-table>tbody>tr:hover>* {
            background: #fff9f5;
        }

        @media (max-width:1200px) {

            .adb-kpi-main,
            .adb-kpi-mini {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .adb-chart-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width:640px) {

            .adb-actions,
            .adb-actions .adb-export,
            .adb-year-form {
                width: 100%;
            }

            .adb-year-form {
                display: grid;
                gap: 10px;
            }

            .adb-filter-field {
                display: grid;
                gap: 12px;
                grid-template-columns: 72px minmax(0, 1fr);
                width: 100%;
            }

            .adb-filter-field .adb-year-label {
                margin: 0 !important;
            }

            .adb-filter-field .adb-year-select {
                max-width: none !important;
                min-width: 0 !important;
            }

            .adb-year-select,
            .adb-export {
                justify-content: center;
                width: 100%;
            }

            .adb-kpi-main,
            .adb-kpi-mini {
                grid-template-columns: 1fr;
            }

            .adb-panel-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .adb-chart-controls {
                align-items: center;
                display: flex;
                flex-wrap: nowrap;
                gap: 8px;
                justify-content: flex-start;
                min-width: 0;
                overflow: visible;
                width: 100%;
            }

            .adb-chart-controls--compact {
                display: flex;
                flex-wrap: nowrap;
            }

            .adb-chart-control {
                flex: 0 0 auto;
                min-width: 0;
                width: auto;
            }

            .adb-chart-control:has(.adb-chart-select:not(.adb-native-select)) {
                flex: 1 1 9rem;
                min-width: 0;
            }

            .adb-chart-select {
                min-height: 38px;
                min-width: 0;
                width: 100%;
            }

            .adb-icon-select {
                flex: 0 0 auto;
                width: auto;
            }

            .adb-icon-btn,
            .dist-settings-btn {
                height: 38px;
                width: 38px;
            }

            .adb-icon-menu {
                left: 0;
                right: auto;
                min-width: min(180px, calc(100vw - 3rem));
            }

            .faculty-chart-body {
                padding: 16px 10px 18px;
            }

            .faculty-chart-stage {
                height: 260px;
                min-width: 520px;
            }
        }

        /* ── Distribution tabs ── */
        .dist-tabs {
            display: flex;
            gap: 0;
            border-bottom: 1px solid #eef2f7;
            padding: 0 18px;
            overflow-x: auto;
        }

        .dist-tab,
        .subj-tab {
            padding: 11px 18px;
            font-size: .8rem;
            font-weight: 700;
            color: #64748b;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            transition: color .15s, border-color .15s;
            margin-bottom: -1px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .dist-tab.active,
        .subj-tab.active {
            color: #F37021;
            border-bottom-color: #F37021;
        }

        .dist-tab:hover:not(.active),
        .subj-tab:hover:not(.active) {
            color: #1e293b;
        }

        .dist-chart-wrap {
            position: relative;
            height: 380px;
        }

        .dist-map-wrap {
            height: 380px;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            z-index: 0;
        }

        .dist-map-wrap .leaflet-container {
            height: 100%;
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif !important;
            z-index: 0;
        }

        .dist-map-wrap .leaflet-pane {
            z-index: 1;
        }

        .dist-map-wrap .leaflet-control-container,
        .dist-map-wrap .leaflet-top,
        .dist-map-wrap .leaflet-bottom {
            z-index: 50;
        }

        .dist-map-legend {
            position: absolute;
            bottom: 12px;
            left: 12px;
            z-index: 500;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(6px);
            border: 1px solid #e5e9f0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: .72rem;
            font-weight: 700;
            color: #475569;
            display: flex;
            flex-direction: column;
            gap: 5px;
            pointer-events: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .08);
        }

        .dist-map-legend span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .dist-map-legend i {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .dist-map-unknown {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 500;
            background: rgba(255, 255, 255, .88);
            border: 1px solid #e5e9f0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: .72rem;
            color: #94a3b8;
            font-weight: 600;
            pointer-events: none;
        }

        .dist-map-tooltip {
            background: #1e293b !important;
            border: none !important;
            color: #fff !important;
            font-family: 'Montserrat', sans-serif !important;
            font-size: .72rem !important;
            font-weight: 700 !important;
            padding: 4px 8px !important;
            border-radius: 6px !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .2) !important;
        }

        .dist-map-tooltip::before {
            border-top-color: #1e293b !important;
        }

        /* ── Map settings button ── */
        .dist-settings-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            background: #fff;
            color: #64748b;
            cursor: pointer;
            transition: all .15s;
            flex-shrink: 0;
        }

        .dist-settings-btn.visible {
            display: flex;
        }

        .dist-settings-btn:hover,
        .dist-settings-btn.active {
            border-color: #F37021;
            color: #F37021;
            background: #fff9f5;
        }

        .dist-settings-btn svg {
            width: 16px;
            height: 16px;
        }

        /* ── Map settings panel (floating overlay) ── */
        .dist-settings-panel {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 600;
            width: 220px;
            background: rgba(255, 255, 255, .97);
            border: 1px solid #e5e9f0;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .14);
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .dist-settings-panel.open {
            display: flex;
        }

        .dist-sp-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: .78rem;
            font-weight: 800;
            color: #1e293b;
        }

        .dist-sp-close {
            width: 22px;
            height: 22px;
            border: none;
            background: none;
            cursor: pointer;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: all .12s;
        }

        .dist-sp-close:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .dist-sp-section {
            padding: 10px 12px;
            border-bottom: 1px solid #f8fafc;
        }

        .dist-sp-section:last-child {
            border-bottom: none;
        }

        .dist-sp-label {
            font-size: .68rem;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 7px;
        }

        .dist-sp-btns {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .dist-sp-btn {
            padding: 4px 10px;
            border: 1px solid #dbe3ef;
            border-radius: 5px;
            font-size: .72rem;
            font-weight: 700;
            color: #64748b;
            background: #fff;
            cursor: pointer;
            transition: all .12s;
            font-family: 'Montserrat', sans-serif;
        }

        .dist-sp-btn.active {
            border-color: #F37021;
            color: #F37021;
            background: #fff9f5;
        }

        .dist-sp-btn:hover:not(.active) {
            border-color: #cbd5e1;
            color: #1e293b;
        }

        .dist-sp-slider {
            width: 100%;
            accent-color: #F37021;
        }

        .dist-sp-slider-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dist-sp-slider-val {
            font-size: .72rem;
            font-weight: 700;
            color: #475569;
            min-width: 32px;
            text-align: right;
        }

        .dist-map-search {
            width: 100%;
            border: 1px solid #dbe3ef;
            border-radius: 6px;
            padding: 5px 8px 5px 26px;
            font-size: .78rem;
            font-family: 'Montserrat', sans-serif;
            color: #1e293b;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='13' height='13' fill='none' stroke='%2394a3b8' stroke-width='2' viewBox='0 0 24 24'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cpath d='M21 21l-4.35-4.35' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat 7px 50%;
            outline: none;
            box-sizing: border-box;
        }

        .dist-map-search:focus {
            border-color: #F37021;
        }

        /* ── Density legend ── */
        .dist-density-legend {
            position: absolute;
            bottom: 12px;
            left: 12px;
            z-index: 500;
            background: rgba(255, 255, 255, .94);
            border: 1px solid #e5e9f0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: .7rem;
            font-weight: 700;
            color: #475569;
            display: none;
            flex-direction: column;
            gap: 4px;
            pointer-events: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .08);
        }

        .dist-density-legend.visible {
            display: flex;
        }

        .dist-density-legend-title {
            font-size: .7rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .dist-density-legend span {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .dist-density-legend i {
            width: 16px;
            height: 10px;
            border-radius: 3px;
            display: inline-block;
            flex-shrink: 0;
        }

        @media (max-width:640px) {

            .dist-chart-wrap,
            .dist-map-wrap {
                height: 280px;
            }
        }

        .subj-card-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 4px 2px 8px;
        }

        .subj-card {
            background: #f8fafc;
            border: 1px solid #e5e9f0;
            border-radius: 10px;
            padding: 12px 14px;
            flex: 1 1 150px;
            max-width: 210px;
            min-width: 130px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            transition: box-shadow .15s, border-color .15s;
        }

        .subj-card:hover {
            border-color: #F37021;
            box-shadow: 0 4px 12px rgba(243, 112, 33, .12);
        }

        .subj-card-name {
            font-size: .72rem;
            font-weight: 700;
            color: #475569;
            line-height: 1.35;
            min-height: 2.1em;
        }

        .subj-card-total {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1;
            margin-top: 2px;
        }

        .subj-card-meta {
            display: flex;
            gap: 8px;
            font-size: .68rem;
            font-weight: 700;
            margin-top: 4px;
        }

        .subj-card-acad {
            color: #3b82f6;
        }

        .subj-card-empl {
            color: #F37021;
        }

        .subj-card-bar {
            height: 4px;
            border-radius: 99px;
            background: #e5e9f0;
            overflow: hidden;
            margin-top: 4px;
        }

        .subj-card-bar-fill {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, #3b82f6, #F37021);
        }

        /* ── Page loader ── */
        #adb-page-loader {
            position: fixed;
            inset: 0;
            z-index: 9000;
            background: rgba(248, 250, 252, .9);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(2px);
            transition: opacity .35s ease;
        }

        #adb-page-loader.adb-loader-done {
            opacity: 0;
            pointer-events: none;
        }

        @keyframes adb-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .adb-loader-spin {
            width: 36px;
            height: 36px;
            border: 3px solid #e5e9f0;
            border-top-color: #F37021;
            border-radius: 50%;
            animation: adb-spin .7s linear infinite;
        }

        /* ── Entrance animations ── */
        @keyframes adb-rise {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .adb-header {
            animation: adb-rise .3s ease both;
        }

        .adb-kpi-card {
            animation: adb-rise .42s cubic-bezier(.22, .68, 0, 1.2) both;
        }

        .adb-kpi-main> :nth-child(1) {
            animation-delay: .05s;
        }

        .adb-kpi-main> :nth-child(2) {
            animation-delay: .11s;
        }

        .adb-kpi-main> :nth-child(3) {
            animation-delay: .17s;
        }

        .adb-kpi-main> :nth-child(4) {
            animation-delay: .23s;
        }

        .adb-mini-card {
            animation: adb-rise .42s cubic-bezier(.22, .68, 0, 1.2) both;
        }

        .adb-kpi-mini> :nth-child(1) {
            animation-delay: .14s;
        }

        .adb-kpi-mini> :nth-child(2) {
            animation-delay: .18s;
        }

        .adb-kpi-mini> :nth-child(3) {
            animation-delay: .22s;
        }

        .adb-kpi-mini> :nth-child(4) {
            animation-delay: .26s;
        }

        .adb-kpi-mini> :nth-child(5) {
            animation-delay: .30s;
        }

        .adb-chart-row>.adb-panel:nth-child(1) {
            animation: adb-rise .4s ease .28s both;
        }

        .adb-chart-row>.adb-panel:nth-child(2) {
            animation: adb-rise .4s ease .34s both;
        }

        @media (prefers-reduced-motion: reduce) {

            .adb-header,
            .adb-kpi-card,
            .adb-mini-card,
            .adb-chart-row>.adb-panel {
                animation: none;
            }
        }
    </style>

    <div id="adb-page-loader">
        <div class="adb-loader-spin"></div>
    </div>

    <div class="adb-header">
        <div class="adb-title">
            <h2>{{ __('admin.admin_dashboard') }}</h2>
            @php
                $peerTypeLabel = match ($peerType) {
                    'academic' => ' · Academic',
                    'employer' => ' · Employer',
                    default => '',
                };
            @endphp
            @if ($selectedFaculty)
                <p>
                    {{ __('admin.overview') }} <strong>{{ $selectedFaculty->name }}</strong>
                    @if ($year)
                        {{ __('peer.year') }} <strong>{{ $year }}</strong>
                    @else
                        – <strong>{{ __('admin.all_years') }}</strong>
                    @endif
                    {{ $peerTypeLabel }}
                    <a href="{{ route('admin.dashboard', array_filter(['year' => $year, 'peer_type' => $peerType])) }}"
                        style="margin-left:8px;font-size:.72rem;color:#F37021;font-weight:700;text-decoration:none;">&times;
                        {{ __('app.btn_reset') }}</a>
                </p>
            @else
                <p>{{ __('admin.overview') }} @if ($year)
                        {{ __('peer.year') }} <strong>{{ $year }}</strong>
                    @else
                        <strong>{{ __('admin.all_years') }}</strong>
                    @endif{{ $peerTypeLabel }}</p>
            @endif
        </div>

        <div class="adb-actions">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="adb-year-form" id="dashFilterForm">
                <div class="adb-filter-field">
                    <label for="dashboard-year" class="adb-year-label">{{ __('peer.year') }}</label>
                    <select id="dashboard-year" name="year" class="adb-year-select" onchange="this.form.submit()"
                        data-select2="false">
                    <option value="0" @selected($year === 0)>{{ __('admin.all_years') }}</option>
                    @foreach (range(now()->year, 2020) as $y)
                        <option value="{{ $y }}" @selected((int) $y === (int) $year)>{{ $y }}</option>
                    @endforeach
                    </select>
                </div>
                <div class="adb-filter-field">
                    <label for="dashboard-faculty" class="adb-year-label">{{ __('app.nav_faculty') }}</label>
                    <select id="dashboard-faculty" name="faculty_id" class="adb-year-select"
                        onchange="this.form.submit()" data-select2="false" style="min-width:140px;max-width:220px;">
                    <option value="">{{ __('app.nav_faculty') }}</option>
                    @foreach ($faculties as $fac)
                        <option value="{{ $fac->id }}" @selected($fac->id === $facultyId)>{{ $fac->code }} –
                            {{ $fac->name }}</option>
                    @endforeach
                    </select>
                </div>
                <div class="adb-filter-field">
                    <label for="dashboard-peer-type" class="adb-year-label">Tipe</label>
                    <select id="dashboard-peer-type" name="peer_type" class="adb-year-select"
                        onchange="this.form.submit()" data-select2="false" style="min-width:110px;">
                    <option value="" @selected($peerType === '')>Semua Tipe</option>
                    <option value="academic" @selected($peerType === 'academic')>Academic</option>
                    <option value="employer" @selected($peerType === 'employer')>Employer</option>
                    </select>
                </div>
            </form>
            <a href="{{ route('reports.export', request()->query() + ['year' => $year]) }}" class="adb-export">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                </svg>
                {{ __('app.btn_export_excel') }}
            </a>
            <button type="button" id="pdfExportBtn" onclick="exportDashboardPdf()" class="adb-export"
                style="background:#dc2626; box-shadow:0 2px 8px rgba(220,38,38,.25);">
                <svg id="pdfBtnIcon" width="16" height="16" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6" />
                </svg>
                <span id="pdfBtnLabel">{{ __('app.btn_export_pdf') }}</span>
            </button>
            {{-- Hidden form for PDF with captured chart images --}}
            <form id="pdfExportForm" method="POST" action="{{ route('admin.dashboard.export-pdf-post') }}"
                style="display:none;" target="sipeerPdfExportWindow">
                @csrf
                <input type="hidden" name="year" value="{{ $year }}">
                <input type="hidden" name="faculty_id" value="{{ $facultyId ?? '' }}">
                <input type="hidden" id="chartFacInput" name="chart_fac">
                <input type="hidden" id="chartTypeInput" name="chart_type">
                <input type="hidden" id="chartDistDepartmentInput" name="chart_department">
                <input type="hidden" id="chartDistInstitutionInput" name="chart_institution">
                <input type="hidden" id="chartDistJobTitleInput" name="chart_job_title">
                <input type="hidden" id="chartDistPositionInput" name="chart_position">
                <input type="hidden" id="chartDistIndustryInput" name="chart_industry">
                <input type="hidden" id="chartDistCompanyInput" name="chart_company">
                <input type="hidden" id="chartSubjectInput" name="chart_subject">
                <input type="hidden" id="chartSubjectBroadInput" name="chart_subject_broad">
                <input type="hidden" id="chartSubjectSpecificInput" name="chart_subject_specific">
                <input type="hidden" id="chartMapInput" name="chart_map">
                <input type="hidden" id="chartMapDomesticInput" name="chart_map_domestic">
                <input type="hidden" id="chartMapIntlInput" name="chart_map_intl">
                <input type="hidden" id="chartPeerTypeInput" name="peer_type" value="{{ $peerType }}">
            </form>
        </div>
    </div>

    <div class="adb-kpi-main">
        <div class="adb-kpi-card" style="background:linear-gradient(135deg,#001848,#002878);">
            <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                </svg></div>
            <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
            </svg>
            <div class="adb-kpi-value">{{ $stats['total_faculties'] }}</div>
            <div class="adb-kpi-label">{{ __('admin.total_faculties') }}</div>
        </div>
        <div class="adb-kpi-card" style="background:linear-gradient(135deg,#14532d,#16a34a);">
            <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg></div>
            <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="adb-kpi-value">{{ $stats['faculties_with_data'] }}</div>
            <div class="adb-kpi-label">{{ __('admin.faculties_with_data') }}{{ $year ? ' ' . $year : '' }}</div>
        </div>
        <div class="adb-kpi-card" style="background:linear-gradient(135deg,#7f1d1d,#dc2626);">
            <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg></div>
            <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
            </svg>
            <div class="adb-kpi-value">{{ $stats['faculties_without_data'] }}</div>
            <div class="adb-kpi-label">{{ __('admin.faculties_without_data') }}{{ $year ? ' ' . $year : '' }}</div>
        </div>
        <div class="adb-kpi-card" style="background:linear-gradient(135deg,#7c2d12,#F37021);">
            <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0" />
                </svg></div>
            <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0" />
            </svg>
            <div class="adb-kpi-value">{{ $stats['total'] }}</div>
            <div class="adb-kpi-label">{{ __('admin.total_records') }}{{ $year ? ' ' . $year : '' }}</div>
        </div>
    </div>

    <div class="adb-kpi-mini">
        @php
            $miniCards = [
                [
                    'value' => $stats['academic_total'],
                    'label' => __('admin.total_academic'),
                    'color' => '#1d4ed8',
                    'border' => '#3b82f6',
                ],
                [
                    'value' => $stats['employer_total'],
                    'label' => __('admin.total_employer'),
                    'color' => '#c2410c',
                    'border' => '#F37021',
                ],
                [
                    'value' => $stats['validated'],
                    'label' => __('app.status_validated'),
                    'color' => '#15803d',
                    'border' => '#16a34a',
                ],
                [
                    'value' => $stats['locked'],
                    'label' => __('app.status_locked'),
                    'color' => '#6d28d9',
                    'border' => '#7c3aed',
                ],
                [
                    'value' => $stats['need_revision'],
                    'label' => __('app.status_need_revision'),
                    'color' => '#92400e',
                    'border' => '#f59e0b',
                ],
            ];
        @endphp
        @foreach ($miniCards as $card)
            <div class="adb-mini-card" style="border-top-color:{{ $card['border'] }};">
                <svg class="adb-mini-icon" style="color:{{ $card['border'] }};" fill="none"
                    stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <div class="adb-mini-value" style="color:{{ $card['color'] }};">{{ $card['value'] }}</div>
                <div class="adb-mini-label">{{ $card['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="adb-chart-row">
        <div class="adb-panel">
            <div class="adb-panel-head adb-chart-head">
                <span
                    class="adb-panel-title">{{ $selectedFaculty ? 'Data ' . $selectedFaculty->code : 'Data Per Fakultas' }}{{ $year ? ' - ' . $year : ' - ' . __('admin.all_years') }}</span>
                <div class="adb-chart-controls faculty-chart-controls">
                    <div class="adb-chart-control">
                        <label class="sr-only">Tipe</label>
                        <select id="facultyChartType" class="adb-chart-select adb-native-select"
                            data-select2="false">
                            <option value="bar">Bar</option>
                            <option value="line">Line</option>
                        </select>
                        <div class="adb-icon-select" data-select-target="facultyChartType">
                            <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_type') }}"
                                aria-label="{{ __('admin.chart_type') }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 19V5m0 14h16M8 16V9m4 7V7m4 9v-5" />
                                </svg>
                            </button>
                            <div class="adb-icon-menu">
                                <button type="button" class="adb-icon-option" data-value="bar"><svg fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 19V5m0 14h16M8 16V9m4 7V7m4 9v-5" />
                                    </svg>Bar</button>
                                <button type="button" class="adb-icon-option" data-value="line"><svg fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 17l5-5 4 3 7-8" />
                                    </svg>Line</button>
                            </div>
                        </div>
                    </div>
                    <div class="adb-chart-control">
                        <select id="facultyChartSeries" class="adb-chart-select" data-select2="false">
                            <option value="all">{{ __('admin.all_data') }}</option>
                            <option value="academic">Academic</option>
                            <option value="employer">Employer</option>
                        </select>
                    </div>
                    <div class="adb-chart-control">
                        <label class="sr-only">Urut</label>
                        <select id="facultyChartSort" class="adb-chart-select adb-native-select"
                            data-select2="false">
                            <option value="alpha">Default</option>
                            <option value="desc">{{ __('admin.sort_desc') }}</option>
                            <option value="asc">{{ __('admin.sort_asc') }}</option>
                        </select>
                        <div class="adb-icon-select" data-select-target="facultyChartSort">
                            <button type="button" class="adb-icon-btn" title="{{ __('admin.data_order') }}"
                                aria-label="{{ __('admin.data_order') }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7h12M3 12h8M3 17h4m14-5l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>
                            <div class="adb-icon-menu">
                                <button type="button" class="adb-icon-option" data-value="alpha"><svg
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h10M4 18h7" />
                                    </svg>Default</button>
                                <button type="button" class="adb-icon-option" data-value="desc"><svg fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h10M7 12h7M7 17h4m10-5l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>{{ __('admin.sort_desc') }}</button>
                                <button type="button" class="adb-icon-option" data-value="asc"><svg fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h4M7 12h7M7 17h10m4-5l-4-4m0 0l-4 4m4-4v12" />
                                    </svg>{{ __('admin.sort_asc') }}</button>
                            </div>
                        </div>
                    </div>
                    <div class="adb-chart-control">
                        <label class="sr-only">Label</label>
                        <select id="facultyChartLabel" class="adb-chart-select adb-native-select"
                            data-select2="false">
                            <option value="value">{{ __('admin.label_number') }}</option>
                            <option value="percent">{{ __('admin.label_percent') }}</option>
                            <option value="both">{{ __('admin.label_both') }}</option>
                            <option value="none">{{ __('admin.label_hide') }}</option>
                        </select>
                        <div class="adb-icon-select" data-select-target="facultyChartLabel">
                            <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_label') }}"
                                aria-label="{{ __('admin.chart_label') }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h10M7 12h6m-6 5h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                            </button>
                            <div class="adb-icon-menu">
                                <button type="button" class="adb-icon-option"
                                    data-value="value">{{ __('admin.label_number') }}</button>
                                <button type="button" class="adb-icon-option"
                                    data-value="percent">{{ __('admin.label_percentage') }}</button>
                                <button type="button" class="adb-icon-option"
                                    data-value="both">{{ __('admin.label_both') }}</button>
                                <button type="button" class="adb-icon-option"
                                    data-value="none">{{ __('admin.label_hide_long') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="adb-panel-body faculty-chart-body">
                <div class="faculty-chart-scroll">
                    <div class="faculty-chart-stage">
                        <canvas id="facChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="adb-panel">
            <div class="adb-panel-head adb-chart-head">
                <span class="adb-panel-title">Komposisi Peer Type</span>
                <div class="adb-chart-controls adb-chart-controls--compact">
                    <div class="adb-chart-control">
                        <label class="sr-only">Tipe</label>
                        <select id="typeChartType" class="adb-chart-select adb-native-select" data-select2="false">
                            <option value="doughnut">Doughnut</option>
                            <option value="pie">Pie</option>
                            <option value="polarArea">Polar</option>
                        </select>
                        <div class="adb-icon-select" data-select-target="typeChartType">
                            <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_type') }}"
                                aria-label="{{ __('admin.chart_type') }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="8" stroke-width="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v8h8" />
                                </svg>
                            </button>
                            <div class="adb-icon-menu">
                                <button type="button" class="adb-icon-option" data-value="doughnut"><svg
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="8" stroke-width="2" />
                                        <circle cx="12" cy="12" r="3" stroke-width="2" />
                                    </svg>Doughnut</button>
                                <button type="button" class="adb-icon-option" data-value="pie"><svg fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="8" stroke-width="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v8h8" />
                                    </svg>Pie</button>
                                <button type="button" class="adb-icon-option" data-value="polarArea"><svg
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16M4 12h16M6.3 6.3l11.4 11.4M17.7 6.3L6.3 17.7" />
                                    </svg>Polar</button>
                            </div>
                        </div>
                    </div>
                    <div class="adb-chart-control">
                        <label class="sr-only">Data</label>
                        <select id="typeChartSeries" class="adb-chart-select adb-native-select" data-select2="false">
                            <option value="all">{{ __('admin.label_all') }}</option>
                            <option value="academic">Academic</option>
                            <option value="employer">Employer</option>
                        </select>
                        <div class="adb-icon-select" data-select-target="typeChartSeries">
                            <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_data') }}"
                                aria-label="{{ __('admin.chart_data') }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 7h16M4 12h10M4 17h6" />
                                </svg>
                            </button>
                            <div class="adb-icon-menu">
                                <button type="button" class="adb-icon-option" data-value="all"><svg fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 7h16M4 12h16M4 17h16" />
                                    </svg>{{ __('admin.label_all') }}</button>
                                <button type="button" class="adb-icon-option" data-value="academic"><svg
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6.253v13M7.5 5C5.754 5 4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253" />
                                    </svg>Academic</button>
                                <button type="button" class="adb-icon-option" data-value="employer"><svg
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m4-14h1m4 0h1m-6 4h1m4 0h1" />
                                    </svg>Employer</button>
                            </div>
                        </div>
                    </div>
                    <div class="adb-chart-control">
                        <label class="sr-only">Label</label>
                        <select id="typeChartLabel" class="adb-chart-select adb-native-select" data-select2="false">
                            <option value="value">{{ __('admin.label_number') }}</option>
                            <option value="percent">{{ __('admin.label_percent') }}</option>
                            <option value="both">{{ __('admin.label_both') }}</option>
                            <option value="none">{{ __('admin.label_hide') }}</option>
                        </select>
                        <div class="adb-icon-select" data-select-target="typeChartLabel">
                            <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_label') }}"
                                aria-label="{{ __('admin.chart_label') }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h10M7 12h6m-6 5h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                            </button>
                            <div class="adb-icon-menu">
                                <button type="button" class="adb-icon-option"
                                    data-value="value">{{ __('admin.label_number') }}</button>
                                <button type="button" class="adb-icon-option"
                                    data-value="percent">{{ __('admin.label_percentage') }}</button>
                                <button type="button" class="adb-icon-option"
                                    data-value="both">{{ __('admin.label_both') }}</button>
                                <button type="button" class="adb-icon-option"
                                    data-value="none">{{ __('admin.label_hide_long') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="adb-panel-body" style="display:flex; flex-direction:column; align-items:center; gap:16px;">
                <canvas id="typeChart" width="170" height="170"></canvas>
                <div class="adb-legend">
                    <span><i class="adb-swatch" style="background:#3b82f6;"></i>Academic</span>
                    <span><i class="adb-swatch" style="background:#F37021;"></i>Employer</span>
                </div>
            </div>
        </div>
    </div>

    <div class="adb-panel" style="margin-bottom:18px;">
        <div class="adb-panel-head adb-chart-head">
            <span class="adb-panel-title">Distribusi
                Peer{{ $year ? ' - ' . $year : ' - ' . __('admin.all_years') }}</span>
            <div class="adb-chart-controls" style="display:flex;align-items:center;gap:8px;">
                {{-- Bar-tab chart controls (department/institution/job_title/position/industry/company) --}}
                <div class="adb-chart-control dist-bar-ctrl" style="display:none;">
                    <label class="sr-only">Tipe</label>
                    <select id="distBarChartType" class="adb-chart-select adb-native-select" data-select2="false">
                        <option value="bar">Bar</option>
                        <option value="line">Line</option>
                        <option value="wordcloud">Wordcloud</option>
                        <option value="card">Card</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="distBarChartType">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_type') }}"
                            aria-label="{{ __('admin.chart_type') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 19V5m0 14h16M8 16V9m4 7V7m4 9v-5" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option" data-value="bar"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 19V5m0 14h16M8 16V9m4 7V7m4 9v-5" />
                                </svg>Bar</button>
                            <button type="button" class="adb-icon-option" data-value="line"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 17l5-5 4 3 7-8" />
                                </svg>Line</button>
                            <button type="button" class="adb-icon-option" data-value="wordcloud"><svg
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h6m-8 4h12M3 5h18a1 1 0 011 1v12a1 1 0 01-1 1H3a1 1 0 01-1-1V6a1 1 0 011-1z" />
                                </svg>Wordcloud</button>
                            <button type="button" class="adb-icon-option" data-value="card"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h6v6H4zM14 6h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" />
                                </svg>Card</button>
                        </div>
                    </div>
                </div>
                <div class="adb-chart-control">
                    <select id="distChartSeries" class="adb-chart-select" data-select2="false">
                        <option value="all">{{ __('admin.all_data') }}</option>
                        <option value="academic">Academic</option>
                        <option value="employer">Employer</option>
                    </select>
                </div>
                <div class="adb-chart-control dist-bar-ctrl" id="distBarSortControl" style="display:none;">
                    <label class="sr-only">Urut</label>
                    <select id="distBarSort" class="adb-chart-select adb-native-select" data-select2="false">
                        <option value="default">Default</option>
                        <option value="desc">{{ __('admin.sort_desc') }}</option>
                        <option value="asc">{{ __('admin.sort_asc') }}</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="distBarSort">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.data_order') }}"
                            aria-label="{{ __('admin.data_order') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7h12M3 12h8M3 17h4m14-5l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option" data-value="default"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h10M4 18h7" />
                                </svg>Default</button>
                            <button type="button" class="adb-icon-option" data-value="desc"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h10M7 12h7M7 17h4m10-5l-4 4m0 0l-4-4m4 4V4" />
                                </svg>{{ __('admin.sort_desc') }}</button>
                            <button type="button" class="adb-icon-option" data-value="asc"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h4M7 12h7M7 17h10m4-5l-4-4m0 0l-4 4m4-4v12" />
                                </svg>{{ __('admin.sort_asc') }}</button>
                        </div>
                    </div>
                </div>
                <div class="adb-chart-control dist-bar-ctrl" id="distBarLabelControl" style="display:none;">
                    <label class="sr-only">Label</label>
                    <select id="distBarLabel" class="adb-chart-select adb-native-select" data-select2="false">
                        <option value="value">{{ __('admin.label_number') }}</option>
                        <option value="percent">{{ __('admin.label_percent') }}</option>
                        <option value="both">{{ __('admin.label_both') }}</option>
                        <option value="none">{{ __('admin.label_hide') }}</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="distBarLabel">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_label') }}"
                            aria-label="{{ __('admin.chart_label') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h10M7 12h6m-6 5h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option"
                                data-value="value">{{ __('admin.label_number') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="percent">{{ __('admin.label_percentage') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="both">{{ __('admin.label_both') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="none">{{ __('admin.label_hide_long') }}</button>
                        </div>
                    </div>
                </div>
                {{-- Wilayah chart controls (shown only when Wilayah tab active) --}}
                <div class="adb-chart-control dist-wilayah-ctrl" style="display:none;">
                    <label class="sr-only">Tipe</label>
                    <select id="distWilayahChartType" class="adb-chart-select adb-native-select"
                        data-select2="false">
                        <option value="bar">Bar</option>
                        <option value="line">Line</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="distWilayahChartType">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_type') }}"
                            aria-label="{{ __('admin.chart_type') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 19V5m0 14h16M8 16V9m4 7V7m4 9v-5" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option" data-value="bar"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 19V5m0 14h16M8 16V9m4 7V7m4 9v-5" />
                                </svg>Bar</button>
                            <button type="button" class="adb-icon-option" data-value="line"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 17l5-5 4 3 7-8" />
                                </svg>Line</button>
                        </div>
                    </div>
                </div>
                <div class="adb-chart-control dist-wilayah-ctrl" style="display:none;">
                    <label class="sr-only">Urut</label>
                    <select id="distWilayahSort" class="adb-chart-select adb-native-select" data-select2="false">
                        <option value="default">Default</option>
                        <option value="desc">{{ __('admin.sort_desc') }}</option>
                        <option value="asc">{{ __('admin.sort_asc') }}</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="distWilayahSort">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.data_order') }}"
                            aria-label="{{ __('admin.data_order') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7h12M3 12h8M3 17h4m14-5l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option" data-value="default"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h10M4 18h7" />
                                </svg>Default</button>
                            <button type="button" class="adb-icon-option" data-value="desc"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h10M7 12h7M7 17h4m10-5l-4 4m0 0l-4-4m4 4V4" />
                                </svg>{{ __('admin.sort_desc') }}</button>
                            <button type="button" class="adb-icon-option" data-value="asc"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h4M7 12h7M7 17h10m4-5l-4-4m0 0l-4 4m4-4v12" />
                                </svg>{{ __('admin.sort_asc') }}</button>
                        </div>
                    </div>
                </div>
                <div class="adb-chart-control dist-wilayah-ctrl" style="display:none;">
                    <label class="sr-only">Label</label>
                    <select id="distWilayahLabel" class="adb-chart-select adb-native-select" data-select2="false">
                        <option value="value">{{ __('admin.label_number') }}</option>
                        <option value="percent">{{ __('admin.label_percent') }}</option>
                        <option value="both">{{ __('admin.label_both') }}</option>
                        <option value="none">{{ __('admin.label_hide') }}</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="distWilayahLabel">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_label') }}"
                            aria-label="{{ __('admin.chart_label') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h10M7 12h6m-6 5h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option"
                                data-value="value">{{ __('admin.label_number') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="percent">{{ __('admin.label_percentage') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="both">{{ __('admin.label_both') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="none">{{ __('admin.label_hide_long') }}</button>
                        </div>
                    </div>
                </div>
                {{-- Gear icon: tampil hanya saat tab peta --}}
                <button type="button" id="distSettingsBtn" class="dist-settings-btn"
                    title="{{ __('admin.map_settings') }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.607 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="dist-tabs">
            <button class="dist-tab" data-tab="department">Departemen</button>
            <button class="dist-tab" data-tab="institution">Institusi</button>
            <button class="dist-tab" data-tab="job_title">Job Title</button>
            <button class="dist-tab" data-tab="position">Position</button>
            <button class="dist-tab" data-tab="industry">Industry</button>
            <button class="dist-tab" data-tab="company">Company</button>
            <button class="dist-tab active" data-tab="country">Negara</button>
            <button class="dist-tab" data-tab="territory">Wilayah</button>
        </div>
        <div class="adb-panel-body">
            <div id="distEmpty"
                style="display:none; text-align:center; padding:48px 0; color:#94a3b8; font-size:.85rem; font-weight:600;">
                <svg width="40" height="40" fill="none" stroke="#cbd5e1" stroke-width="1.5"
                    viewBox="0 0 24 24" style="margin:0 auto 10px; display:block;">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                {{ __('admin.no_category_data') }}
            </div>
            <div class="dist-chart-wrap" id="distChartWrap">
                <canvas id="distChart"></canvas>
            </div>
            <div id="distCardGrid" class="subj-card-grid" style="display:none;"></div>
            <div id="distMapWrap" style="display:none; position:relative;">
                <div class="dist-map-wrap" id="distMap"></div>

                {{-- Settings panel (floating overlay on map) --}}
                <div class="dist-settings-panel" id="distSettingsPanel">
                    <div class="dist-sp-head">
                        <span>{{ __('admin.map_settings') }}</span>
                        <button type="button" class="dist-sp-close" id="distSettingsClose"
                            aria-label="{{ __('admin.close') }}">
                            <svg width="14" height="14" fill="none" stroke="currentColor"
                                stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="dist-sp-section">
                        <div class="dist-sp-label">Jenis Peta</div>
                        <div class="dist-sp-btns">
                            <button type="button" class="dist-sp-btn active" data-basemap="carto">CARTO</button>
                            <button type="button" class="dist-sp-btn" data-basemap="osm">OSM</button>
                            <button type="button" class="dist-sp-btn" data-basemap="satellite">Satelit</button>
                            <button type="button" class="dist-sp-btn" data-basemap="topo">Topo</button>
                        </div>
                    </div>
                    <div class="dist-sp-section">
                        <div class="dist-sp-label">Opacity Peta Dasar</div>
                        <div class="dist-sp-slider-row">
                            <input type="range" id="distBasemapOpacity" class="dist-sp-slider" min="0"
                                max="100" value="100">
                            <span class="dist-sp-slider-val" id="distBasemapOpacityVal">100%</span>
                        </div>
                    </div>
                    <div class="dist-sp-section">
                        <div class="dist-sp-label">Data</div>
                        <div class="dist-sp-btns">
                            <button type="button" class="dist-sp-btn active"
                                data-series="all">{{ __('admin.label_all') }}</button>
                            <button type="button" class="dist-sp-btn" data-series="academic">Academic</button>
                            <button type="button" class="dist-sp-btn" data-series="employer">Employer</button>
                        </div>
                    </div>
                    <div class="dist-sp-section" id="distDensitySection">
                        <div class="dist-sp-label">Tampilan</div>
                        <div class="dist-sp-btns" style="margin-bottom:8px;">
                            <button type="button" class="dist-sp-btn active"
                                data-displaymode="density">Densitas</button>
                            <button type="button" class="dist-sp-btn" data-displaymode="presence">Ada Data</button>
                        </div>
                        <div class="dist-sp-label" style="margin-top:4px;">Opacity</div>
                        <div class="dist-sp-slider-row">
                            <input type="range" id="distDensityOpacity" class="dist-sp-slider" min="20"
                                max="100" value="90">
                            <span class="dist-sp-slider-val" id="distDensityOpacityVal">90%</span>
                        </div>
                    </div>
                    <div class="dist-sp-section">
                        <div class="dist-sp-label">{{ __('admin.map_search_label') }}</div>
                        <input type="search" id="distMapSearch" class="dist-map-search"
                            placeholder="{{ __('admin.map_search_placeholder') }}">
                    </div>
                </div>

                {{-- Density legend (choropleth) --}}
                <div class="dist-density-legend" id="distDensityLegend">
                    <div class="dist-density-legend-title" id="distDensityTitle">{{ __('admin.map_density_label') }}
                    </div>
                </div>
                {{-- Peer type legend (territory bubbles) --}}
                <div class="dist-map-legend" id="distMapLegend">
                    <span><i style="background:#3b82f6;"></i>Academic</span>
                    <span><i style="background:#F37021;"></i>Employer</span>
                    <span><i style="background:#8b5cf6;"></i>Campuran</span>
                </div>
                <div class="dist-map-unknown" id="distMapUnknown" style="display:none;"></div>
            </div>
            {{-- Wilayah bar chart (shown below map on Wilayah tab) --}}
            <div id="wilayahChartArea" style="display:none; padding:12px 4px 4px;">
                <canvas id="wilayahChart"></canvas>
            </div>
        </div>
    </div>

    <div class="adb-panel" style="margin-bottom:18px;">
        <div class="adb-panel-head adb-chart-head">
            <span class="adb-panel-title">Distribusi Bidang
                Studi{{ $year ? ' - ' . $year : ' - ' . __('admin.all_years') }}</span>
            <div class="adb-chart-controls" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <div class="adb-chart-control">
                    <label class="sr-only">Tipe</label>
                    <select id="subjectChartType" class="adb-chart-select adb-native-select" data-select2="false">
                        <option value="bar">Bar</option>
                        <option value="line">Line</option>
                        <option value="wordcloud">Wordcloud</option>
                        <option value="card">Card</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="subjectChartType">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_type') }}"
                            aria-label="{{ __('admin.chart_type') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 19V5m0 14h16M8 16V9m4 7V7m4 9v-5" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option" data-value="bar"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 19V5m0 14h16M8 16V9m4 7V7m4 9v-5" />
                                </svg>Bar</button>
                            <button type="button" class="adb-icon-option" data-value="line"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 17l5-5 4 3 7-8" />
                                </svg>Line</button>
                            <button type="button" class="adb-icon-option" data-value="wordcloud"><svg
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h6m-8 4h12M3 5h18a1 1 0 011 1v12a1 1 0 01-1 1H3a1 1 0 01-1-1V6a1 1 0 011-1z" />
                                </svg>Wordcloud</button>
                            <button type="button" class="adb-icon-option" data-value="card"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h6v6H4zM14 6h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" />
                                </svg>Card</button>
                        </div>
                    </div>
                </div>
                <div class="adb-chart-control">
                    <select id="subjectChartSeries" class="adb-chart-select" data-select2="false">
                        <option value="all">{{ __('admin.all_data') }}</option>
                        <option value="academic">Academic</option>
                        <option value="employer">Employer</option>
                    </select>
                </div>
                <div class="adb-chart-control" id="subjectSortControl">
                    <label class="sr-only">Urut</label>
                    <select id="subjectChartSort" class="adb-chart-select adb-native-select" data-select2="false">
                        <option value="default">Default</option>
                        <option value="desc">{{ __('admin.sort_desc') }}</option>
                        <option value="asc">{{ __('admin.sort_asc') }}</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="subjectChartSort">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.data_order') }}"
                            aria-label="{{ __('admin.data_order') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7h12M3 12h8M3 17h4m14-5l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option" data-value="default"><svg
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h10M4 18h7" />
                                </svg>Default</button>
                            <button type="button" class="adb-icon-option" data-value="desc"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h10M7 12h7M7 17h4m10-5l-4 4m0 0l-4-4m4 4V4" />
                                </svg>{{ __('admin.sort_desc') }}</button>
                            <button type="button" class="adb-icon-option" data-value="asc"><svg fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h4M7 12h7M7 17h10m4-5l-4-4m0 0l-4 4m4-4v12" />
                                </svg>{{ __('admin.sort_asc') }}</button>
                        </div>
                    </div>
                </div>
                <div class="adb-chart-control" id="subjectLabelControl">
                    <label class="sr-only">Label</label>
                    <select id="subjectChartLabel" class="adb-chart-select adb-native-select"
                        data-select2="false">
                        <option value="value">{{ __('admin.label_number') }}</option>
                        <option value="percent">{{ __('admin.label_percent') }}</option>
                        <option value="both">{{ __('admin.label_both') }}</option>
                        <option value="none">{{ __('admin.label_hide') }}</option>
                    </select>
                    <div class="adb-icon-select" data-select-target="subjectChartLabel">
                        <button type="button" class="adb-icon-btn" title="{{ __('admin.chart_label') }}"
                            aria-label="{{ __('admin.chart_label') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h10M7 12h6m-6 5h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </button>
                        <div class="adb-icon-menu">
                            <button type="button" class="adb-icon-option"
                                data-value="value">{{ __('admin.label_number') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="percent">{{ __('admin.label_percentage') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="both">{{ __('admin.label_both') }}</button>
                            <button type="button" class="adb-icon-option"
                                data-value="none">{{ __('admin.label_hide_long') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="dist-tabs">
            <button class="subj-tab active" data-stab="broad">Broad Subject</button>
            <button class="subj-tab" data-stab="specific">Specific Subject</button>
        </div>
        <div class="adb-panel-body">
            <div id="subjectEmpty"
                style="display:none; text-align:center; padding:48px 0; color:#94a3b8; font-size:.85rem; font-weight:600;">
                <svg width="40" height="40" fill="none" stroke="#cbd5e1" stroke-width="1.5"
                    viewBox="0 0 24 24" style="margin:0 auto 10px; display:block;">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                {{ __('admin.no_category_data') }}
            </div>
            <div id="subjectChartWrap" style="position:relative; height:260px; display:none;">
                <canvas id="subjectChart"></canvas>
            </div>
            <div id="subjectCardGrid" class="subj-card-grid" style="display:none;"></div>
        </div>
    </div>

    <div class="adb-panel">
        <div class="adb-panel-head">
            <span
                class="adb-panel-title">{{ __('admin.stats_by_faculty') }}{{ $year ? ' - ' . $year : ' - ' . __('admin.all_years') }}</span>
            <a href="{{ route('faculties.index') }}"
                class="btn btn-secondary btn-sm">{{ __('app.nav_faculty') }}</a>
        </div>
        <div class="adb-table-wrap">
            @php
                $grandFacultyTotal = max(1, collect($facultyStats)->sum('total'));
            @endphp
            @if ($academicTarget && $academicTarget->is_active && $academicTarget->target_total)
                <div
                    style="background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;padding:8px 14px;border-radius:8px;font-size:.8rem;margin-bottom:6px;">
                    {{ __('admin.target_active') }} ({{ __('peer.academic_peer') }}):
                    <strong>{{ $academicTarget->year }}</strong> — {{ __('admin.target_total') }}:
                    <strong>{{ number_format($academicTarget->target_total) }}</strong>
                </div>
            @elseif($academicTarget && !$academicTarget->is_active)
                <div
                    style="background:#f9fafb;border:1px solid #e5e7eb;color:#6b7280;padding:8px 14px;border-radius:8px;font-size:.8rem;margin-bottom:6px;">
                    {{ __('admin.target_disabled') }} ({{ __('peer.academic_peer') }})
                </div>
            @endif
            @if ($employerTarget && $employerTarget->is_active && $employerTarget->target_total)
                <div
                    style="background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;padding:8px 14px;border-radius:8px;font-size:.8rem;margin-bottom:10px;">
                    {{ __('admin.target_active') }} ({{ __('peer.employer_peer') }}):
                    <strong>{{ $employerTarget->year }}</strong> — {{ __('admin.target_total') }}:
                    <strong>{{ number_format($employerTarget->target_total) }}</strong>
                </div>
            @elseif($employerTarget && !$employerTarget->is_active)
                <div
                    style="background:#f9fafb;border:1px solid #e5e7eb;color:#6b7280;padding:8px 14px;border-radius:8px;font-size:.8rem;margin-bottom:10px;">
                    {{ __('admin.target_disabled') }} ({{ __('peer.employer_peer') }})
                </div>
            @endif
            <table class="data-table js-data-table adb-table" data-dt-page-length="10">
                <thead>
                    <tr>
                        <th>{{ __('app.nav_faculty') }}</th>
                        <th style="text-align:center;">{{ __('admin.total_academic') }}</th>
                        <th style="text-align:center;">{{ __('admin.total_employer') }}</th>
                        <th style="text-align:center;">{{ __('admin.total_records') }}</th>
                        <th>{{ __('admin.proportion') }}</th>
                        @if ($hasAcademicTarget)
                            <th>{{ __('admin.progress_target') }} ({{ __('peer.academic_peer') }})</th>
                        @endif
                        @if ($hasEmployerTarget)
                            <th>{{ __('admin.progress_target') }} ({{ __('peer.employer_peer') }})</th>
                        @endif
                        <th style="text-align:center;">{{ __('app.status') }}</th>
                        <th style="text-align:center;" data-dt-orderable="false" data-dt-searchable="false">
                            {{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($facultyStats as $fs)
                        @php
                            $proportion = min(100, round(($fs['total'] / $grandFacultyTotal) * 100));
                            $academicProgressTarget =
                                $hasAcademicTarget && !empty($fs['academic_target_total'])
                                    ? min(100, round(($fs['academic'] / $fs['academic_target_total']) * 100))
                                    : 0;
                            $employerProgressTarget =
                                $hasEmployerTarget && !empty($fs['employer_target_total'])
                                    ? min(100, round(($fs['employer'] / $fs['employer_target_total']) * 100))
                                    : 0;
                        @endphp
                        <tr>
                            <td>
                                <div class="fac-name">
                                    <div class="fac-chip">{{ $fs['faculty']->code }}</div>
                                    <div class="fac-text">
                                        <span class="fac-title">{{ $fs['faculty']->name }}</span>
                                        <span class="fac-code">{{ $fs['faculty']->code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="metric-cell" style="color:#1d4ed8;">{{ $fs['academic'] }}</td>
                            <td class="metric-cell" style="color:#c2410c;">{{ $fs['employer'] }}</td>
                            <td class="metric-cell" style="color:#1e293b;">{{ $fs['total'] }}</td>
                            <td class="progress-cell" data-order="{{ $proportion }}">
                                <div class="progress-meta">
                                    <span>{{ $fs['total'] }} data</span>
                                    <span>{{ $proportion }}%</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width:{{ $proportion }}%;"></div>
                                </div>
                            </td>
                            @if ($hasAcademicTarget)
                                <td class="progress-cell" data-order="{{ $academicProgressTarget }}">
                                    @if (!empty($fs['academic_target_total']))
                                        <div class="progress-meta">
                                            <span>{{ $fs['academic'] }} /
                                                {{ number_format($fs['academic_target_total']) }}{{ $fs['academic_target_is_specific'] ? '' : ' (' . __('admin.target_global_fallback') . ')' }}</span>
                                            <span
                                                style="color:{{ $academicProgressTarget >= 100 ? '#16a34a' : '#f37021' }};font-weight:700;">{{ $academicProgressTarget }}%</span>
                                        </div>
                                        <div class="progress-track">
                                            <div class="progress-fill"
                                                style="width:{{ $academicProgressTarget }}%;background:{{ $academicProgressTarget >= 100 ? '#16a34a' : '#f37021' }};">
                                            </div>
                                        </div>
                                    @else
                                        <span style="color:#9ca3af;">—</span>
                                    @endif
                                </td>
                            @endif
                            @if ($hasEmployerTarget)
                                <td class="progress-cell" data-order="{{ $employerProgressTarget }}">
                                    @if (!empty($fs['employer_target_total']))
                                        <div class="progress-meta">
                                            <span>{{ $fs['employer'] }} /
                                                {{ number_format($fs['employer_target_total']) }}{{ $fs['employer_target_is_specific'] ? '' : ' (' . __('admin.target_global_fallback') . ')' }}</span>
                                            <span
                                                style="color:{{ $employerProgressTarget >= 100 ? '#16a34a' : '#f37021' }};font-weight:700;">{{ $employerProgressTarget }}%</span>
                                        </div>
                                        <div class="progress-track">
                                            <div class="progress-fill"
                                                style="width:{{ $employerProgressTarget }}%;background:{{ $employerProgressTarget >= 100 ? '#16a34a' : '#f37021' }};">
                                            </div>
                                        </div>
                                    @else
                                        <span style="color:#9ca3af;">—</span>
                                    @endif
                                </td>
                            @endif
                            <td style="text-align:center;">
                                @if ($fs['total'] > 0)
                                    <span class="badge badge-validated">{{ __('app.active') }}</span>
                                @else
                                    <span class="badge badge-need_revision">{{ __('app.inactive') }}</span>
                                @endif
                            </td>
                            <td style="text-align:center;">
                                <a href="{{ route('peer-records.index', 'academic') }}?faculty_id={{ $fs['faculty']->id }}"
                                    class="btn btn-secondary btn-sm">{{ __('admin.recent_records') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/topojson-client@3.1.0/dist/topojson-client.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-chart-wordcloud@4/build/index.umd.min.js"></script>
    <script>
        const facultyRows = @json($chartFacultyRows);
        const yearlyStats = @json($yearlyStats);
        const allYears = @json($year === 0);

        const phpStats = {
            academicTotal: @json($stats['academic_total']),
            employerTotal: @json($stats['employer_total']),
            validated: @json($stats['validated']),
            locked: @json($stats['locked']),
            needRevision: @json($stats['need_revision']),
            total: @json($stats['total'])
        };

        const distData = {
            department: @json($topDepartments),
            institution: @json($topInstitutions),
            job_title: @json($topJobTitles),
            position: @json($topPositions),
            industry: @json($topIndustries),
            company: @json($topCompanies),
            country: @json($topCountries),
            territory: @json($topTerritories)
        };

        const chartColors = {
            academic: '#3b82f6',
            employer: '#F37021',
        };

        const formatPercent = (value, total) => total > 0 ? `${Math.round((value / total) * 100)}%` : '0%';

        const formatChartLabel = (value, total, mode) => {
            if (mode === 'none') {
                return '';
            }

            if (mode === 'percent') {
                return formatPercent(value, total);
            }

            if (mode === 'both') {
                return `${value} (${formatPercent(value, total)})`;
            }

            return String(value);
        };

        const percentLabelPlugin = {
            id: 'percentLabelPlugin',
            afterDatasetsDraw(chart) {
                const {
                    ctx,
                    chartArea
                } = chart;
                const chartType = chart.config.type;
                const pluginOpts = chart.options.plugins.percentLabelPlugin;
                const mode = (pluginOpts && pluginOpts.mode) ? pluginOpts.mode : 'value';

                if (mode === 'none') {
                    return;
                }

                const visibleTotal = chart.data.datasets.reduce((sum, dataset, datasetIndex) => {
                    if (!chart.isDatasetVisible(datasetIndex)) {
                        return sum;
                    }

                    return sum + dataset.data.reduce((dataSum, value) => dataSum + Number(value || 0), 0);
                }, 0);

                ctx.save();
                ctx.font = '700 10px Montserrat, sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';

                chart.data.datasets.forEach((dataset, datasetIndex) => {
                    if (!chart.isDatasetVisible(datasetIndex)) {
                        return;
                    }

                    const meta = chart.getDatasetMeta(datasetIndex);

                    meta.data.forEach((element, index) => {
                        const value = Number(dataset.data[index] || 0);
                        if (value <= 0) {
                            return;
                        }

                        const label = formatChartLabel(value, visibleTotal, mode);

                        if (!label) {
                            return;
                        }

                        if (['doughnut', 'pie', 'polarArea'].includes(chartType)) {
                            const position = element.tooltipPosition();
                            ctx.fillStyle = '#fff';
                            ctx.textAlign = 'center';
                            ctx.fillText(label, position.x, position.y);
                            return;
                        }

                        const position = element.tooltipPosition();
                        ctx.fillStyle = '#334155';

                        if (chart.options.indexAxis === 'y') {
                            // Horizontal bar: label at the right end of bar
                            ctx.textAlign = 'left';
                            ctx.fillText(label, element.x + 4, position.y);
                        } else {
                            // Vertical bar / line: label above the bar
                            ctx.textAlign = 'center';
                            const y = Math.max(chartArea.top + 10, position.y - 12);
                            ctx.fillText(label, position.x, y);
                        }
                    });
                });

                ctx.restore();
            }
        };

        Chart.register(percentLabelPlugin);

        // ── Wordcloud value/percent overlay ──────────────────
        const wcValuePlugin = {
            id: 'wcValuePlugin',
            afterDraw(chart) {
                if (chart.config.type !== 'wordCloud') return;
                // Read from raw config to avoid Chart.js option resolution stripping objects
                const rawPlugins = (chart.config.options || {}).plugins || {};
                const opts = rawPlugins.wcValuePlugin;
                if (!opts || !opts.rows || !opts.vals) return;
                const mode = opts.mode || 'value';
                if (mode === 'none') return;

                const {
                    ctx
                } = chart;
                const meta = chart.getDatasetMeta(0);
                const {
                    rows,
                    vals,
                    total
                } = opts;

                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'top';

                meta.data.forEach(function(el, i) {
                    const val = vals[i];
                    if (!val) return;
                    const pct = total > 0 ? Math.round(val / total * 100) + '%' : '0%';
                    const text = mode === 'percent' ? pct :
                        mode === 'both' ? val + ' (' + pct + ')' :
                        String(val);

                    const size = (el.options && el.options.size) ? el.options.size : 14;
                    const fs = Math.max(9, Math.round(size * 0.3));

                    ctx.font = '700 ' + fs + 'px Montserrat, sans-serif';
                    ctx.fillStyle = 'rgba(30,41,59,0.68)';
                    ctx.fillText(text, el.x, el.y + size * 0.5 + 2);
                });

                ctx.restore();
            }
        };
        Chart.register(wcValuePlugin);

        let facultyChart;
        let typeChart;

        const syncIconSelect = (wrap) => {
            const select = document.getElementById(wrap.dataset.selectTarget);

            if (!select) {
                return;
            }

            wrap.querySelectorAll('.adb-icon-option').forEach((option) => {
                option.classList.toggle('active', option.dataset.value === select.value);
            });
        };

        const alignIconMenu = (wrap) => {
            const menu = wrap.querySelector('.adb-icon-menu');
            if (!menu) return;

            wrap.classList.remove('menu-align-right');
            menu.style.visibility = 'hidden';
            menu.style.display = 'block';

            const rect = menu.getBoundingClientRect();
            const gutter = 12;
            if (rect.right > window.innerWidth - gutter) {
                wrap.classList.add('menu-align-right');
            }

            menu.style.display = '';
            menu.style.visibility = '';
        };

        document.querySelectorAll('.adb-icon-select').forEach((wrap) => {
            const select = document.getElementById(wrap.dataset.selectTarget);
            const button = wrap.querySelector('.adb-icon-btn');

            if (!select || !button) {
                return;
            }

            button.addEventListener('click', (event) => {
                event.stopPropagation();
                document.querySelectorAll('.adb-icon-select.open').forEach((openWrap) => {
                    if (openWrap !== wrap) {
                        openWrap.classList.remove('open');
                    }
                });
                syncIconSelect(wrap);
                wrap.classList.toggle('open');
                if (wrap.classList.contains('open')) {
                    alignIconMenu(wrap);
                }
            });

            wrap.querySelectorAll('.adb-icon-option').forEach((option) => {
                option.addEventListener('click', () => {
                    select.value = option.dataset.value;
                    select.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                    wrap.classList.remove('open');
                    syncIconSelect(wrap);
                });
            });

            syncIconSelect(wrap);
        });

        document.addEventListener('click', () => {
            document.querySelectorAll('.adb-icon-select.open').forEach((wrap) => wrap.classList.remove('open'));
        });

        const getFacultyRows = () => {
            if (allYears) {
                return [...yearlyStats].sort((a, b) => a.year - b.year);
            }

            const sortMode = document.getElementById('facultyChartSort').value;
            const seriesMode = document.getElementById('facultyChartSeries').value;

            return [...facultyRows].sort((a, b) => {
                if (sortMode === 'alpha') {
                    return a.code.localeCompare(b.code);
                }

                const aValue = seriesMode === 'all' ? a.total : a[seriesMode];
                const bValue = seriesMode === 'all' ? b.total : b[seriesMode];

                return sortMode === 'asc' ? aValue - bValue : bValue - aValue;
            });
        };

        const buildFacultyDatasets = (rows) => {
            const chartType = document.getElementById('facultyChartType').value;
            const seriesMode = document.getElementById('facultyChartSeries').value;
            const lineOptions = chartType === 'line' ? {
                fill: false,
                tension: .32,
                pointRadius: 4,
                pointHoverRadius: 5
            } : {
                borderRadius: 5,
                borderSkipped: false
            };

            const datasetFor = (key, label) => ({
                label,
                data: rows.map((row) => row[key]),
                backgroundColor: chartType === 'line' ? `${chartColors[key]}22` : chartColors[key],
                borderColor: chartColors[key],
                borderWidth: chartType === 'line' ? 2 : 0,
                ...lineOptions,
            });

            if (seriesMode === 'academic') {
                return [datasetFor('academic', 'Academic')];
            }

            if (seriesMode === 'employer') {
                return [datasetFor('employer', 'Employer')];
            }

            return [datasetFor('academic', 'Academic'), datasetFor('employer', 'Employer')];
        };

        const renderFacultyChart = () => {
            const chartType = document.getElementById('facultyChartType').value;
            const labelMode = document.getElementById('facultyChartLabel').value;
            const rows = getFacultyRows();
            const isMobile = window.matchMedia('(max-width: 640px)').matches;

            if (facultyChart) {
                facultyChart.destroy();
            }

            const labels = allYears ?
                rows.map((row) => row.year) :
                rows.map((row) => row.code);

            facultyChart = new Chart(document.getElementById('facChart'), {
                type: chartType,
                data: {
                    labels,
                    datasets: buildFacultyDatasets(rows),
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: isMobile ? 14 : 20,
                            right: isMobile ? 8 : 0,
                            bottom: isMobile ? 8 : 0,
                            left: isMobile ? 4 : 0
                        }
                    },
                    plugins: {
                        percentLabelPlugin: {
                            mode: labelMode
                        },
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    family: 'Montserrat',
                                    size: 11,
                                    weight: 600
                                },
                                boxWidth: 10
                            }
                        },
                        tooltip: {
                            callbacks: {
                                afterLabel(context) {
                                    const total = context.chart.data.datasets.reduce((sum, dataset,
                                        datasetIndex) => {
                                        if (!context.chart.isDatasetVisible(datasetIndex)) {
                                            return sum;
                                        }

                                        return sum + dataset.data.reduce((dataSum, value) => dataSum +
                                            Number(value || 0), 0);
                                    }, 0);

                                    return `Persentase: ${formatPercent(context.parsed.y, total)}`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                autoSkip: false,
                                maxRotation: isMobile ? 55 : 50,
                                minRotation: isMobile ? 35 : 0,
                                font: {
                                    family: 'Montserrat',
                                    size: isMobile ? 9 : 10
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#eef2f7'
                            },
                            ticks: {
                                font: {
                                    family: 'Montserrat',
                                    size: isMobile ? 9 : 10
                                },
                                precision: 0
                            }
                        }
                    }
                }
            });
        };

        const getTypeChartData = () => {
            const seriesMode = document.getElementById('typeChartSeries').value;

            if (allYears) {
                const years = yearlyStats.map((r) => r.year);

                if (seriesMode === 'academic') {
                    return {
                        isBar: true,
                        labels: years,
                        datasets: [{
                            label: 'Academic',
                            data: yearlyStats.map((r) => r.academic),
                            backgroundColor: chartColors.academic,
                            borderWidth: 0,
                            borderRadius: 5
                        }]
                    };
                }

                if (seriesMode === 'employer') {
                    return {
                        isBar: true,
                        labels: years,
                        datasets: [{
                            label: 'Employer',
                            data: yearlyStats.map((r) => r.employer),
                            backgroundColor: chartColors.employer,
                            borderWidth: 0,
                            borderRadius: 5
                        }]
                    };
                }

                return {
                    isBar: true,
                    labels: years,
                    datasets: [{
                        label: 'Academic',
                        data: yearlyStats.map((r) => r.academic),
                        backgroundColor: chartColors.academic,
                        borderWidth: 0,
                        borderRadius: 5
                    }, {
                        label: 'Employer',
                        data: yearlyStats.map((r) => r.employer),
                        backgroundColor: chartColors.employer,
                        borderWidth: 0,
                        borderRadius: 5
                    }]
                };
            }

            if (seriesMode === 'academic') {
                return {
                    isBar: false,
                    labels: ['Academic'],
                    data: [phpStats.academicTotal],
                    colors: [chartColors.academic],
                };
            }

            if (seriesMode === 'employer') {
                return {
                    isBar: false,
                    labels: ['Employer'],
                    data: [phpStats.employerTotal],
                    colors: [chartColors.employer],
                };
            }

            return {
                isBar: false,
                labels: ['Academic', 'Employer'],
                data: [phpStats.academicTotal, phpStats.employerTotal],
                colors: [chartColors.academic, chartColors.employer],
            };
        };

        const renderTypeChart = () => {
            const chartType = document.getElementById('typeChartType').value;
            const labelMode = document.getElementById('typeChartLabel').value;
            const chartData = getTypeChartData();
            const canvas = document.getElementById('typeChart');

            if (typeChart) {
                typeChart.destroy();
            }

            if (chartData.isBar) {
                canvas.removeAttribute('width');
                canvas.removeAttribute('height');
                canvas.style.width = '';
                canvas.style.height = '';

                typeChart = new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: chartData.datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            percentLabelPlugin: {
                                mode: labelMode
                            },
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Montserrat',
                                        size: 11,
                                        weight: 600
                                    },
                                    boxWidth: 10
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    afterLabel(context) {
                                        const total = yearlyStats[context.dataIndex] ?
                                            yearlyStats[context.dataIndex].total : 0;
                                        return `Persentase: ${formatPercent(context.parsed.y, total)}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Montserrat',
                                        size: 10
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: '#eef2f7'
                                },
                                ticks: {
                                    font: {
                                        family: 'Montserrat',
                                        size: 10
                                    },
                                    precision: 0
                                }
                            }
                        }
                    }
                });
                return;
            }

            canvas.setAttribute('width', '170');
            canvas.setAttribute('height', '170');

            typeChart = new Chart(canvas, {
                type: chartType,
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        data: chartData.data,
                        backgroundColor: chartData.colors,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: false,
                    cutout: chartType === 'doughnut' ? '66%' : 0,
                    plugins: {
                        percentLabelPlugin: {
                            mode: labelMode
                        },
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label(context) {
                                    const total = context.dataset.data.reduce((sum, value) => sum + Number(
                                        value || 0), 0);
                                    return `${context.label}: ${context.parsed} (${formatPercent(context.parsed, total)})`;
                                }
                            }
                        }
                    }
                }
            });
        };

        ['facultyChartType', 'facultyChartSeries', 'facultyChartSort', 'facultyChartLabel'].forEach((id) => {
            document.getElementById(id).addEventListener('change', renderFacultyChart);
        });

        ['typeChartType', 'typeChartSeries', 'typeChartLabel'].forEach((id) => {
            document.getElementById(id).addEventListener('change', renderTypeChart);
        });

        renderFacultyChart();
        renderTypeChart();

        // ── Distribution chart / map ──────────────────────────
        // When true, newly-created Chart.js instances skip their grow-in animation so
        // PDF export captures don't race a still-animating chart (causes blank/half bars).
        let isExportCapture = false;
        let distChart;
        let wilayahChart = null;
        let activeDistTab = 'country';
        let distLeafletMap = null;
        let mapMarkerLayer = null;
        let worldGeoLayer = null;

        const truncate = (str, n = 38) => str && str.length > n ? str.slice(0, n) + '…' : (str || '—');

        // Country name → ISO 3166-1 numeric (for choropleth matching world-atlas)
        const countryNameToISO = {
            'Afghanistan': 4,
            'Albania': 8,
            'Algeria': 12,
            'Angola': 24,
            'Argentina': 32,
            'Armenia': 51,
            'Australia': 36,
            'Austria': 40,
            'Azerbaijan': 31,
            'Bahrain': 48,
            'Bangladesh': 50,
            'Belgium': 56,
            'Bolivia': 68,
            'Bosnia and Herzegovina': 70,
            'Brazil': 76,
            'Bulgaria': 100,
            'Cambodia': 116,
            'Canada': 124,
            'Chile': 152,
            'China': 156,
            'Colombia': 170,
            'Croatia': 191,
            'Cuba': 192,
            'Czech Republic': 203,
            'Denmark': 208,
            'Ecuador': 218,
            'Egypt': 818,
            'Ethiopia': 231,
            'Finland': 246,
            'France': 250,
            'Germany': 276,
            'Ghana': 288,
            'Greece': 300,
            'Hong Kong': 344,
            'Hungary': 348,
            'India': 356,
            'Indonesia': 360,
            'Iran': 364,
            'Iraq': 368,
            'Ireland': 372,
            'Israel': 376,
            'Italy': 380,
            'Japan': 392,
            'Jordan': 400,
            'Kazakhstan': 398,
            'Kenya': 404,
            'Kuwait': 414,
            'Lebanon': 422,
            'Libya': 434,
            'Malaysia': 458,
            'Mexico': 484,
            'Morocco': 504,
            'Myanmar': 104,
            'Nepal': 524,
            'Netherlands': 528,
            'New Zealand': 554,
            'Nigeria': 566,
            'North Korea': 408,
            'Norway': 578,
            'Oman': 512,
            'Pakistan': 586,
            'Peru': 604,
            'Philippines': 608,
            'Poland': 616,
            'Portugal': 620,
            'Qatar': 634,
            'Romania': 642,
            'Russia': 643,
            'Saudi Arabia': 682,
            'Serbia': 688,
            'Singapore': 702,
            'South Africa': 710,
            'South Korea': 410,
            'Spain': 724,
            'Sri Lanka': 144,
            'Sudan': 736,
            'Sweden': 752,
            'Switzerland': 756,
            'Syria': 760,
            'Taiwan': 158,
            'Thailand': 764,
            'Tunisia': 788,
            'Turkey': 792,
            'Ukraine': 804,
            'United Arab Emirates': 784,
            'United Kingdom': 826,
            'United States': 840,
            'Vietnam': 704,
            'Yemen': 887,
            'Zimbabwe': 716,
        };

        // City / territory coordinates (lat, lng)
        const territoryCoords = {
            // Indonesia
            'Jakarta': [-6.2088, 106.8456],
            'Bandung': [-6.9175, 107.6191],
            'Semarang': [-6.9932, 110.4203],
            'Surabaya': [-7.2575, 112.7521],
            'Yogyakarta': [-7.7972, 110.3688],
            'Medan': [3.5952, 98.6722],
            'Makassar': [-5.1477, 119.4327],
            'Bali': [-8.3405, 115.0920],
            'Cilegon': [-6.0174, 106.0580],
            'Malang': [-7.9666, 112.6326],
            'Batam': [1.1301, 104.0529],
            'Padang': [-0.9471, 100.4172],
            // USA
            'Massachusetts': [42.4072, -71.3824],
            'California': [36.7783, -119.4179],
            'New York': [40.7128, -74.0060],
            'Texas': [31.9686, -99.9018],
            'Washington D.C.': [38.9072, -77.0369],
            'Illinois': [40.6331, -89.3985],
            'Florida': [27.6648, -81.5158],
            'Ohio': [40.4173, -82.9071],
            // Japan
            'Tokyo': [35.6762, 139.6503],
            'Osaka': [34.6937, 135.5023],
            'Kyoto': [35.0116, 135.7681],
            'Yokohama': [35.4437, 139.6380],
            'Sapporo': [43.0618, 141.3545],
            // UK
            'London': [51.5074, -0.1278],
            'Oxford': [51.7520, -1.2577],
            'Cambridge': [52.2053, 0.1218],
            'Edinburgh': [55.9533, -3.1883],
            'Manchester': [53.4808, -2.2426],
            // China
            'Beijing': [39.9042, 116.4074],
            'Shanghai': [31.2304, 121.4737],
            'Hangzhou': [30.2741, 120.1551],
            'Guangzhou': [23.1291, 113.2644],
            'Shenzhen': [22.5431, 114.0579],
            'Wuhan': [30.5928, 114.3055],
            // Malaysia
            'Kuala Lumpur': [3.1390, 101.6869],
            'Penang': [5.4141, 100.3288],
            'Johor': [1.4927, 103.7414],
            'Bangi': [2.9617, 101.7765],
            'Cyberjaya': [2.9213, 101.6559],
            // Singapore
            'Singapore': [1.3521, 103.8198],
            // India
            'Delhi': [28.6139, 77.2090],
            'Mumbai': [19.0760, 72.8777],
            'Bangalore': [12.9716, 77.5946],
            'Chennai': [13.0827, 80.2707],
            'Hyderabad': [17.3850, 78.4867],
            'Pune': [18.5204, 73.8567],
            // Europe
            'Paris': [48.8566, 2.3522],
            'Berlin': [52.5200, 13.4050],
            'Munich': [48.1351, 11.5820],
            'Aachen': [50.7753, 6.0839],
            'Stuttgart': [48.7758, 9.1829],
            'Frankfurt': [50.1109, 8.6821],
            'Amsterdam': [52.3676, 4.9041],
            'The Hague': [52.0705, 4.3007],
            'Wageningen': [51.9692, 5.6636],
            'Warsaw': [52.2297, 21.0122],
            'Lyngby': [55.7704, 12.5237],
            'Copenhagen': [55.6761, 12.5683],
            'Brussels': [50.8503, 4.3517],
            'Vienna': [48.2082, 16.3738],
            'Zurich': [47.3769, 8.5417],
            'Stockholm': [59.3293, 18.0686],
            'Oslo': [59.9139, 10.7522],
            'Helsinki': [60.1699, 24.9384],
            'Rome': [41.9028, 12.4964],
            'Milan': [45.4654, 9.1859],
            'Madrid': [40.4168, -3.7038],
            'Lisbon': [38.7223, -9.1393],
            'Prague': [50.0755, 14.4378],
            'Budapest': [47.4979, 19.0402],
            'Bucharest': [44.4268, 26.1025],
            'Athens': [37.9838, 23.7275],
            // South Korea
            'Seoul': [37.5665, 126.9780],
            'Busan': [35.1796, 129.0756],
            'Suwon': [37.2636, 127.0286],
            // Australia
            'Sydney': [-33.8688, 151.2093],
            'Melbourne': [-37.8136, 144.9631],
            'Brisbane': [-27.4698, 153.0251],
            'Victoria': [-37.8136, 144.9631],
            'Queensland': [-27.4698, 153.0251],
            'Perth': [-31.9505, 115.8605],
            // Middle East
            'Dubai': [25.2048, 55.2708],
            'Abu Dhabi': [24.4539, 54.3773],
            'Riyadh': [24.7136, 46.6753],
            'Dhahran': [26.2172, 50.1971],
            'Doha': [25.2854, 51.5310],
            'Beirut': [33.8938, 35.5018],
            'Amman': [31.9539, 35.9106],
            'Tel Aviv': [32.0853, 34.7818],
            // East Asia
            'Taipei': [25.0330, 121.5654],
            'Keelung': [25.1276, 121.7392],
            'Hong Kong': [22.3193, 114.1694],
            'Hanoi': [21.0285, 105.8542],
            'Ho Chi Minh City': [10.8231, 106.6297],
            'Can Tho': [10.0341, 105.7878],
            'Bangkok': [13.7563, 100.5018],
            'Manila': [14.5995, 120.9842],
            // South Asia / Africa / Americas
            'Dhaka': [23.8103, 90.4125],
            'Karachi': [24.8607, 67.0011],
            'São Paulo': [-23.5505, -46.6333],
            'Buenos Aires': [-34.6037, -58.3816],
            'Lagos': [6.5244, 3.3792],
            'Nairobi': [-1.2921, 36.8219],
            'Cairo': [30.0444, 31.2357],
            'Johannesburg': [-26.2041, 28.0473],
            'Cape Town': [-33.9249, 18.4241],
        };

        // ── Map popup helper ────────────────────────────────
        const popupHtml = (r) => {
            const lbl = r.label != null ? r.label : (r.name != null ? r.name : '');
            return '<div style="font-family:Montserrat,sans-serif;font-size:.8rem;min-width:140px;line-height:1.7;">' +
                '<strong style="display:block;margin-bottom:4px;font-size:.88rem;">' + lbl + '</strong>' +
                '<span style="color:#3b82f6;">● Academic: <b>' + r.academic + '</b></span><br>' +
                '<span style="color:#F37021;">● Employer: <b>' + r.employer + '</b></span><br>' +
                '<span style="color:#475569;">Total: <b>' + r.total + '</b></span>' +
                '</div>';
        };

        // ── Basemap definitions ─────────────────────────────
        const BASEMAPS = {
            carto: {
                url: 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png',
                opts: {
                    attribution: '&copy; OSM &copy; CARTO',
                    subdomains: 'abcd',
                    maxZoom: 19
                },
            },
            osm: {
                url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                opts: {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                    maxZoom: 19
                },
            },
            satellite: {
                url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                opts: {
                    attribution: 'Tiles &copy; Esri',
                    maxZoom: 19
                },
            },
            topo: {
                url: 'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png',
                opts: {
                    attribution: '&copy; OpenTopoMap',
                    maxZoom: 17
                },
            },
        };
        let activeTileLayer = null;
        let activeBasemapKey = 'carto';

        // ── Lazy-init base map ──────────────────────────────
        const ensureMap = () => {
            if (distLeafletMap) return;
            distLeafletMap = L.map('distMap', {
                scrollWheelZoom: false,
                zoomControl: true
            }).setView([20, 10], 2);
            const bm = BASEMAPS[activeBasemapKey];
            activeTileLayer = L.tileLayer(bm.url, bm.opts).addTo(distLeafletMap);
            mapMarkerLayer = L.layerGroup().addTo(distLeafletMap);
        };

        let basemapOpacity = 1.0;
        let densityOpacity = 0.9;

        // ── Switch basemap ──────────────────────────────────
        const switchBasemap = (key) => {
            if (!BASEMAPS[key] || !distLeafletMap) return;
            activeBasemapKey = key;
            if (activeTileLayer) {
                distLeafletMap.removeLayer(activeTileLayer);
                activeTileLayer = null;
            }
            const bm = BASEMAPS[key];
            activeTileLayer = L.tileLayer(bm.url, bm.opts).addTo(distLeafletMap);
            if (activeTileLayer.setOpacity) activeTileLayer.setOpacity(basemapOpacity);
        };

        // ── Settings panel ──────────────────────────────────
        const settingsBtn = document.getElementById('distSettingsBtn');
        const settingsPanel = document.getElementById('distSettingsPanel');
        const settingsClose = document.getElementById('distSettingsClose');

        settingsBtn.addEventListener('click', function() {
            var isOpen = settingsPanel.classList.contains('open');
            settingsPanel.classList.toggle('open', !isOpen);
            settingsBtn.classList.toggle('active', !isOpen);
        });
        settingsClose.addEventListener('click', function() {
            settingsPanel.classList.remove('open');
            settingsBtn.classList.remove('active');
        });

        var displayMode = 'presence'; // 'density' | 'presence'

        // Basemap buttons inside settings panel
        document.querySelectorAll('.dist-sp-btn[data-basemap]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.dist-sp-btn[data-basemap]').forEach(function(b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');
                switchBasemap(btn.dataset.basemap);
            });
        });

        // Series buttons inside settings panel (sync with head select)
        var headSeriesSelect = document.getElementById('distChartSeries');
        document.querySelectorAll('.dist-sp-btn[data-series]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.dist-sp-btn[data-series]').forEach(function(b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');
                headSeriesSelect.value = btn.dataset.series;
                if (isMapTab(activeDistTab)) renderDistMap();
                else renderDistChart();
            });
        });
        // Keep settings panel series buttons in sync when head select changes
        headSeriesSelect.addEventListener('change', function() {
            var val = this.value;
            document.querySelectorAll('.dist-sp-btn[data-series]').forEach(function(b) {
                b.classList.toggle('active', b.dataset.series === val);
            });
        });

        // Display mode buttons (Densitas / Ada Data)
        document.querySelectorAll('.dist-sp-btn[data-displaymode]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.dist-sp-btn[data-displaymode]').forEach(function(b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');
                displayMode = btn.dataset.displaymode;
                if (activeDistTab === 'country') renderDistMap();
            });
        });

        // Basemap opacity slider
        var basemapOpacitySlider = document.getElementById('distBasemapOpacity');
        var basemapOpacityVal = document.getElementById('distBasemapOpacityVal');
        basemapOpacitySlider.addEventListener('input', function() {
            basemapOpacity = parseInt(this.value, 10) / 100;
            basemapOpacityVal.textContent = this.value + '%';
            if (activeTileLayer && activeTileLayer.setOpacity) activeTileLayer.setOpacity(basemapOpacity);
        });

        // Density opacity slider
        var densityOpacitySlider = document.getElementById('distDensityOpacity');
        var densityOpacityVal = document.getElementById('distDensityOpacityVal');
        densityOpacitySlider.addEventListener('input', function() {
            densityOpacity = parseInt(this.value, 10) / 100;
            densityOpacityVal.textContent = this.value + '%';
            if (worldGeoLayer) {
                worldGeoLayer.setStyle(function() {
                    return {
                        fillOpacity: densityOpacity
                    };
                });
            }
        });

        // ── Preload world TopoJSON in background ────────────
        let worldTopoPromise = fetch('https://cdn.jsdelivr.net/npm/world-atlas@2.0.2/countries-110m.json')
            .then(r => r.json()).catch(() => null);

        // ── Choropleth for Country tab ──────────────────────
        const renderChoropleth = async (rows, series) => {
            const topo = await worldTopoPromise;
            if (!topo || typeof topojson === 'undefined') return false;

            const geoData = topojson.feature(topo, topo.objects.countries);

            // Build ISO → row data map
            const isoMap = {};
            rows.forEach(r => {
                const iso = countryNameToISO[r.label];
                if (iso != null) isoMap[String(iso)] = r;
            });

            const getVal = (row) => series === 'academic' ? Number(row.academic) : series === 'employer' ? Number(
                row.employer) : Number(row.total);
            const vals = rows.map(getVal).filter(function(v) {
                return v > 0;
            });
            const maxVal = Math.max(1, ...vals);
            const seriesLabel = series === 'academic' ? 'Academic' : series === 'employer' ? 'Employer' : 'Total';

            // Color ramps per series
            const densityRamps = {
                academic: ['#dbeafe', '#93c5fd', '#3b82f6', '#1d4ed8', '#1e3a8a'],
                employer: ['#ffedd5', '#fdba74', '#F37021', '#c2410c', '#7c2d12'],
                mixed: ['#ede9fe', '#c4b5fd', '#8b5cf6', '#6d28d9', '#4c1d95'],
            };
            const rampKey = series === 'academic' ? 'academic' : series === 'employer' ? 'employer' : 'mixed';
            const ramp = densityRamps[rampKey];

            // Compute 5 equal-width breakpoints from actual values
            const step = maxVal / 5;
            const breaks = [
                Math.ceil(step), Math.ceil(step * 2), Math.ceil(step * 3), Math.ceil(step * 4), maxVal
            ];

            // Presence mode: color by which type exists
            const getPresenceColor = function(row) {
                const acad = Number(row.academic) > 0;
                const empl = Number(row.employer) > 0;
                if (series === 'academic') return acad ? '#3b82f6' : '#f1f5f9';
                if (series === 'employer') return empl ? '#F37021' : '#f1f5f9';
                // series = all: 3-way
                if (acad && empl) return '#8b5cf6';
                if (acad) return '#3b82f6';
                if (empl) return '#F37021';
                return '#f1f5f9';
            };

            const getColor = function(row) {
                const val = getVal(row);
                if (!val) return '#f1f5f9';
                if (displayMode === 'presence') return getPresenceColor(row);
                // density: 5 levels by equal-width breaks
                if (val <= breaks[0]) return ramp[0];
                if (val <= breaks[1]) return ramp[1];
                if (val <= breaks[2]) return ramp[2];
                if (val <= breaks[3]) return ramp[3];
                return ramp[4];
            };

            if (worldGeoLayer) {
                distLeafletMap.removeLayer(worldGeoLayer);
                worldGeoLayer = null;
            }
            if (mapMarkerLayer) mapMarkerLayer.clearLayers();

            worldGeoLayer = L.geoJSON(geoData, {
                style: function(feature) {
                    const row = isoMap[String(feature.id)];
                    if (!row) return {
                        fillColor: '#f1f5f9',
                        color: '#e2e8f0',
                        weight: 0.5,
                        fillOpacity: 0.5
                    };
                    return {
                        fillColor: getColor(row),
                        color: '#fff',
                        weight: 0.8,
                        fillOpacity: densityOpacity
                    };
                },
                onEachFeature: function(feature, layer) {
                    const row = isoMap[String(feature.id)];
                    if (!row) return;
                    layer.bindPopup(popupHtml(row));
                    layer.on('mouseover', function() {
                        this.setStyle({
                            weight: 2.5,
                            color: '#F37021',
                            fillOpacity: 1
                        });
                        this.bringToFront();
                    });
                    layer.on('mouseout', function() {
                        worldGeoLayer.resetStyle(this);
                    });
                }
            }).addTo(distLeafletMap);

            // Update legend
            const densityLegend = document.getElementById('distDensityLegend');
            let levels;
            let titleText;

            if (displayMode === 'presence') {
                titleText = 'Kehadiran Data';
                if (series === 'academic') {
                    levels = [{
                        color: '#f1f5f9',
                        label: 'Tidak ada data'
                    }, {
                        color: '#3b82f6',
                        label: 'Academic'
                    }, ];
                } else if (series === 'employer') {
                    levels = [{
                        color: '#f1f5f9',
                        label: 'Tidak ada data'
                    }, {
                        color: '#F37021',
                        label: 'Employer'
                    }, ];
                } else {
                    levels = [{
                        color: '#f1f5f9',
                        label: 'Tidak ada data'
                    }, {
                        color: '#3b82f6',
                        label: 'Academic'
                    }, {
                        color: '#F37021',
                        label: 'Employer'
                    }, {
                        color: '#8b5cf6',
                        label: 'Keduanya'
                    }, ];
                }
            } else {
                titleText = 'Densitas: ' + seriesLabel;
                levels = [{
                    color: '#f1f5f9',
                    label: 'Tidak ada data'
                }, {
                    color: ramp[0],
                    label: '1 – ' + breaks[0]
                }, {
                    color: ramp[1],
                    label: (breaks[0] + 1) + ' – ' + breaks[1]
                }, {
                    color: ramp[2],
                    label: (breaks[1] + 1) + ' – ' + breaks[2]
                }, {
                    color: ramp[3],
                    label: (breaks[2] + 1) + ' – ' + breaks[3]
                }, {
                    color: ramp[4],
                    label: (breaks[3] + 1) + ' – ' + breaks[4]
                }, ];
            }

            const levelHtml = levels.map(function(l) {
                return '<span><i style="background:' + l.color +
                    ';border:1px solid rgba(0,0,0,.08);"></i>' + l.label + '</span>';
            }).join('');
            densityLegend.innerHTML = '<div class="dist-density-legend-title">' + titleText + '</div>' + levelHtml;
            densityLegend.classList.add('visible');
            document.getElementById('distMapLegend').style.display = 'none';

            document.getElementById('distMapUnknown').style.display = 'none';
            return true;
        };

        // ── Domestic / International choropleth for Wilayah tab ─────
        const renderDomesticIntlChoropleth = async (rows, series) => {
            const topo = await worldTopoPromise;
            if (!topo || typeof topojson === 'undefined') return;

            const geoData = topojson.feature(topo, topo.objects.countries);

            const isoMap = {};
            rows.forEach(r => {
                const iso = countryNameToISO[r.label];
                if (iso != null) isoMap[String(iso)] = r;
            });

            const getVal = (row) => series === 'academic' ? Number(row.academic) : series === 'employer' ? Number(
                row.employer) : Number(row.total);

            const INDONESIA_ISO = '360';
            const COLOR_DOMESTIC = '#10b981';
            const COLOR_INTL = '#3b82f6';

            if (worldGeoLayer) {
                distLeafletMap.removeLayer(worldGeoLayer);
                worldGeoLayer = null;
            }
            if (mapMarkerLayer) mapMarkerLayer.clearLayers();

            worldGeoLayer = L.geoJSON(geoData, {
                style: function(feature) {
                    const isoStr = String(feature.id);
                    const row = isoMap[isoStr];
                    if (!row) return {
                        fillColor: '#f1f5f9',
                        color: '#e2e8f0',
                        weight: 0.5,
                        fillOpacity: 0.5
                    };
                    const val = getVal(row);
                    if (!val) return {
                        fillColor: '#f1f5f9',
                        color: '#e2e8f0',
                        weight: 0.5,
                        fillOpacity: 0.5
                    };
                    const clr = isoStr === INDONESIA_ISO ? COLOR_DOMESTIC : COLOR_INTL;
                    return {
                        fillColor: clr,
                        color: '#fff',
                        weight: 0.8,
                        fillOpacity: densityOpacity
                    };
                },
                onEachFeature: function(feature, layer) {
                    const row = isoMap[String(feature.id)];
                    if (!row) return;
                    layer.bindPopup(popupHtml(row));
                    layer.on('mouseover', function() {
                        this.setStyle({
                            weight: 2.5,
                            color: '#F37021',
                            fillOpacity: 1
                        });
                        this.bringToFront();
                    });
                    layer.on('mouseout', function() {
                        worldGeoLayer.resetStyle(this);
                    });
                }
            }).addTo(distLeafletMap);

            const densityLegend = document.getElementById('distDensityLegend');
            densityLegend.innerHTML =
                '<div class="dist-density-legend-title">{{ __('admin.region_category') }}</div>' +
                '<span><i style="background:#10b981;border:1px solid rgba(0,0,0,.08);"></i>Domestik (Indonesia)</span>' +
                '<span><i style="background:#3b82f6;border:1px solid rgba(0,0,0,.08);"></i>Internasional</span>' +
                '<span><i style="background:#f1f5f9;border:1px solid rgba(0,0,0,.08);"></i>Tidak ada data</span>';
            densityLegend.classList.add('visible');
            document.getElementById('distMapLegend').style.display = 'none';
            document.getElementById('distMapUnknown').style.display = 'none';
        };

        // ── Wilayah bar chart — 2 bars: Domestik vs Internasional ──
        const renderWilayahChart = () => {
            const rows = distData.country || [];
            const series = document.getElementById('distChartSeries').value;
            const sortMode = document.getElementById('distWilayahSort').value;
            const labelMode = document.getElementById('distWilayahLabel').value;
            const chartType = document.getElementById('distWilayahChartType').value;
            const chartArea = document.getElementById('wilayahChartArea');

            if (!rows.length) {
                chartArea.style.display = 'none';
                return;
            }

            const INDONESIA_ISO = '360';

            // Aggregate into Domestik (Indonesia) vs Internasional
            let domAc = 0,
                domEmp = 0,
                domTot = 0;
            let intlAc = 0,
                intlEmp = 0,
                intlTot = 0;
            rows.forEach(r => {
                const iso = countryNameToISO[r.label];
                if (String(iso) === INDONESIA_ISO) {
                    domAc += Number(r.academic);
                    domEmp += Number(r.employer);
                    domTot += Number(r.total);
                } else {
                    intlAc += Number(r.academic);
                    intlEmp += Number(r.employer);
                    intlTot += Number(r.total);
                }
            });

            const pickVal = (ac, emp, tot) => series === 'academic' ? ac : series === 'employer' ? emp : tot;

            let items = [{
                label: 'Domestik (Indonesia)',
                value: pickVal(domAc, domEmp, domTot),
                color: '#10b981',
                ac: domAc,
                emp: domEmp,
                tot: domTot
            }, {
                label: 'Internasional',
                value: pickVal(intlAc, intlEmp, intlTot),
                color: '#3b82f6',
                ac: intlAc,
                emp: intlEmp,
                tot: intlTot
            }];

            if (sortMode === 'desc') items.sort((a, b) => b.value - a.value);
            else if (sortMode === 'asc') items.sort((a, b) => a.value - b.value);

            const grandTotal = items[0].value + items[1].value;

            const isLine = chartType === 'line';
            const canvas = document.getElementById('wilayahChart');
            canvas.style.height = isLine ? '180px' : '110px';
            chartArea.style.display = 'block';

            if (wilayahChart) {
                wilayahChart.destroy();
                wilayahChart = null;
            }

            wilayahChart = new Chart(canvas, {
                type: isLine ? 'line' : 'bar',
                data: {
                    labels: items.map(it => it.label),
                    datasets: [{
                        label: series === 'employer' ? 'Employer' : series === 'academic' ? 'Academic' :
                            'Total',
                        data: items.map(it => it.value),
                        backgroundColor: isLine ? items.map(it => it.color + '33') : items.map(it => it
                            .color),
                        borderColor: items.map(it => it.color),
                        borderWidth: isLine ? 2 : 0,
                        borderRadius: isLine ? 0 : 6,
                        borderSkipped: false,
                        ...(isLine ? {
                            fill: false,
                            tension: 0.32,
                            pointRadius: 6,
                            pointBackgroundColor: items.map(it => it.color)
                        } : {})
                    }]
                },
                options: {
                    indexAxis: isLine ? 'x' : 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            right: 24
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                title: (ti) => ti[0] ? items[ti[0].dataIndex].label : '',
                                afterBody: (ti) => {
                                    const it = items[ti[0].dataIndex];
                                    if (!it) return [];
                                    const pct = grandTotal > 0 ? ((it.value / grandTotal) * 100).toFixed(
                                        1) : '0.0';
                                    return [`Academic: ${it.ac}`, `Employer: ${it.emp}`, `Total: ${it.tot}`,
                                        `${pct}% dari total`
                                    ];
                                }
                            }
                        },
                        percentLabelPlugin: {
                            mode: labelMode,
                            grandTotal
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: {
                                color: '#eef2f7'
                            },
                            ticks: {
                                font: {
                                    family: 'Montserrat',
                                    size: 11
                                },
                                precision: 0
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: 'Montserrat',
                                    size: 11,
                                    weight: 600
                                }
                            }
                        }
                    }
                }
            });
        };

        // ── Bubble markers for Territory tab ───────────────
        const renderBubbles = (rows, series) => {
            if (worldGeoLayer) {
                distLeafletMap.removeLayer(worldGeoLayer);
                worldGeoLayer = null;
            }
            mapMarkerLayer.clearLayers();

            const maxVal = Math.max(1, ...rows.map(r => Number(r.total)));
            const missing = [];

            rows.forEach(r => {
                const latlng = territoryCoords[r.label];
                if (!latlng) {
                    missing.push(r.label);
                    return;
                }

                let val, clr;
                if (series === 'academic') {
                    val = Number(r.academic);
                    clr = '#3b82f6';
                } else if (series === 'employer') {
                    val = Number(r.employer);
                    clr = '#F37021';
                } else {
                    val = Number(r.total);
                    const ratio = val > 0 ? Number(r.academic) / val : 0.5;
                    clr = ratio > 0.65 ? '#3b82f6' : (ratio < 0.35 ? '#F37021' : '#8b5cf6');
                }
                if (val <= 0) return;

                // sqrt scale — max 13px keeps bubbles from overlapping
                const radius = Math.max(5, Math.min(13, 5 + Math.sqrt(val / maxVal) * 8));

                L.circleMarker(latlng, {
                        radius,
                        fillColor: clr,
                        color: '#fff',
                        weight: 1.5,
                        opacity: 1,
                        fillOpacity: 0.82,
                    }).bindTooltip(r.label, {
                        permanent: false,
                        direction: 'top',
                        className: 'dist-map-tooltip'
                    })
                    .bindPopup(popupHtml(r))
                    .addTo(mapMarkerLayer);
            });

            // Show peer legend, hide density legend
            const legend = document.getElementById('distMapLegend');
            legend.style.display = 'flex';
            if (series === 'academic') legend.innerHTML =
                '<span><i style="background:#3b82f6;border-radius:50%;"></i>Academic</span>';
            else if (series === 'employer') legend.innerHTML =
                '<span><i style="background:#F37021;border-radius:50%;"></i>Employer</span>';
            else legend.innerHTML =
                '<span><i style="background:#3b82f6;border-radius:50%;"></i>Academic</span><span><i style="background:#F37021;border-radius:50%;"></i>Employer</span><span><i style="background:#8b5cf6;border-radius:50%;"></i>Campuran</span>';
            document.getElementById('distDensityLegend').classList.remove('visible');

            const unknownEl = document.getElementById('distMapUnknown');
            if (missing.length) {
                unknownEl.style.display = 'block';
                unknownEl.textContent = `Tidak dipetakan: ${missing.join(', ')}`;
            } else unknownEl.style.display = 'none';
        };

        // ── Render chart (department / institution / job_title / position / industry / company) ─────────
        var distBarLikeTabs = ['department', 'institution', 'job_title', 'position', 'industry', 'company'];
        var isDistBarLikeTab = function(tab) {
            return distBarLikeTabs.indexOf(tab) !== -1;
        };

        const destroyDistChart = () => {
            if (distChart) {
                distChart.destroy();
                distChart = null;
            }
        };

        const getDistRows = (limitBar) => {
            const sort = document.getElementById('distBarSort').value;
            const series = document.getElementById('distChartSeries').value;
            let raw = [...(distData[activeDistTab] || [])];

            if (sort !== 'default') {
                const val = (r) => series === 'academic' ? Number(r.academic) : series === 'employer' ? Number(r
                    .employer) : Number(r.total);
                raw.sort((a, b) => sort === 'desc' ? val(b) - val(a) : val(a) - val(b));
            }
            if (limitBar) raw = raw.slice(0, 15);
            return raw;
        };

        const renderDistBar = (rows, series, chartType, labelMode) => {
            document.getElementById('distChartWrap').style.display = 'block';
            document.getElementById('distCardGrid').style.display = 'none';

            const lineOpts = chartType === 'line' ? {
                fill: false,
                tension: .32,
                pointRadius: 3,
                pointHoverRadius: 5
            } : {
                borderRadius: 4,
                borderSkipped: false
            };

            const ds = (key, label, color) => ({
                label,
                data: rows.map(r => Number(r[key])),
                backgroundColor: chartType === 'line' ? color + '33' : color,
                borderColor: color,
                borderWidth: chartType === 'line' ? 2 : 0,
                ...lineOpts,
            });

            let datasets;
            if (series === 'academic') datasets = [ds('academic', 'Academic', '#3b82f6')];
            else if (series === 'employer') datasets = [ds('employer', 'Employer', '#F37021')];
            else datasets = [ds('academic', 'Academic', '#3b82f6'), ds('employer', 'Employer', '#F37021')];

            destroyDistChart();
            distChart = new Chart(document.getElementById('distChart'), {
                type: chartType === 'line' ? 'line' : 'bar',
                data: {
                    labels: rows.map(r => truncate(r.label)),
                    datasets
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: isExportCapture ? false : undefined,
                    layout: {
                        padding: {
                            right: 16
                        }
                    },
                    plugins: {
                        percentLabelPlugin: {
                            mode: labelMode
                        },
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    family: 'Montserrat',
                                    size: 11,
                                    weight: 600
                                },
                                boxWidth: 10
                            }
                        },
                        tooltip: {
                            callbacks: {
                                title: (items) => {
                                    const r = rows[items[0].dataIndex];
                                    return r ? (r.label || '') : '';
                                },
                                afterBody: (items) => {
                                    const r = rows[items[0].dataIndex];
                                    return r ? [`Total: ${r.total}`] : [];
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: {
                                color: '#eef2f7'
                            },
                            ticks: {
                                font: {
                                    family: 'Montserrat',
                                    size: 10
                                },
                                precision: 0
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: 'Montserrat',
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        };

        const renderDistWordcloud = (rows, series, labelMode) => {
            document.getElementById('distChartWrap').style.display = 'block';
            document.getElementById('distCardGrid').style.display = 'none';

            const vals = rows.map(r => series === 'academic' ? Number(r.academic) : series === 'employer' ? Number(r
                .employer) : Number(r.total));
            const totalVal = vals.reduce((s, v) => s + v, 0);
            const colors = rows.map(r => {
                if (series === 'academic') return '#3b82f6';
                if (series === 'employer') return '#F37021';
                const ratio = Number(r.total) > 0 ? Number(r.academic) / Number(r.total) : 0.5;
                return ratio > 0.65 ? '#3b82f6' : ratio < 0.35 ? '#F37021' : '#8b5cf6';
            });

            destroyDistChart();
            distChart = new Chart(document.getElementById('distChart'), {
                type: 'wordCloud',
                data: {
                    labels: rows.map(r => r.label),
                    datasets: [{
                        label: 'Data',
                        data: vals,
                        color: colors,
                        hoverColor: '#F37021'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        wcValuePlugin: {
                            mode: labelMode,
                            rows,
                            vals,
                            total: totalVal
                        },
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                title: (ctx) => {
                                    const r = rows[ctx.dataIndex];
                                    return r ? r.label : '';
                                },
                                label: (ctx) => {
                                    const r = rows[ctx.dataIndex];
                                    return r ? [`Academic: ${r.academic}`, `Employer: ${r.employer}`,
                                        `Total: ${r.total}`
                                    ] : [];
                                }
                            }
                        }
                    },
                    elements: {
                        word: {
                            minFontSize: 12,
                            maxFontSize: 44,
                            fontFamily: 'Montserrat, sans-serif',
                            fontStyle: 'normal',
                            fontWeight: '700',
                            padding: 4,
                            rotate: 0,
                            rotationSteps: 1,
                            shrinkToFit: true,
                            fit: true,
                        }
                    }
                }
            });
        };

        const renderDistCards = (rows, series) => {
            document.getElementById('distChartWrap').style.display = 'none';
            const grid = document.getElementById('distCardGrid');
            grid.style.display = 'flex';

            const mainColor = series === 'academic' ? '#3b82f6' : '#F37021';

            grid.innerHTML = rows.map((r) => {
                const mainVal = series === 'academic' ? Number(r.academic) : series === 'employer' ? Number(r
                    .employer) : Number(r.total);
                const acad = Number(r.academic),
                    empl = Number(r.employer),
                    tot = Number(r.total);
                const acadPct = tot > 0 ? Math.round(acad / tot * 100) : 0;
                const metaHtml = series === 'all' ?
                    `<span class="subj-card-acad">A: ${acad}</span><span class="subj-card-empl">E: ${empl}</span>` :
                    `<span style="color:#64748b;font-size:.66rem;">dari total ${tot}</span>`;

                return `<div class="subj-card">
                    <div class="subj-card-name">${r.label}</div>
                    <div class="subj-card-total" style="color:${mainColor};">${mainVal}</div>
                    <div class="subj-card-meta">${metaHtml}</div>
                    <div class="subj-card-bar">
                        <div class="subj-card-bar-fill" style="width:${acadPct}%;background:linear-gradient(90deg,#3b82f6,#F37021);"></div>
                    </div>
                </div>`;
            }).join('');
        };

        const renderDistChart = () => {
            document.getElementById('distMapWrap').style.display = 'none';

            const barLike = isDistBarLikeTab(activeDistTab);
            const chartType = barLike ? document.getElementById('distBarChartType').value : 'bar';
            const labelMode = barLike ? document.getElementById('distBarLabel').value : 'value';
            const series = document.getElementById('distChartSeries').value;
            const empty = document.getElementById('distEmpty');
            const isBarLine = chartType === 'bar' || chartType === 'line';
            const isCard = chartType === 'card';

            const rows = barLike ? getDistRows(isBarLine) : (distData[activeDistTab] || []);

            if (!rows.length) {
                empty.style.display = 'block';
                document.getElementById('distChartWrap').style.display = 'none';
                document.getElementById('distCardGrid').style.display = 'none';
                destroyDistChart();
                return;
            }
            empty.style.display = 'none';

            if (isCard) {
                destroyDistChart();
                renderDistCards(rows, series);
            } else if (chartType === 'wordcloud') {
                renderDistWordcloud(rows, series, labelMode);
            } else {
                renderDistBar(rows, series, chartType, labelMode);
            }
        };

        // ── Helpers ─────────────────────────────────────────
        var isMapTab = function(tab) {
            return tab === 'country' || tab === 'territory';
        };
        var searchQuery = '';

        var getFilteredRows = function(tab) {
            var rows = distData[tab] || [];
            if (!searchQuery) return rows;
            var q = searchQuery.toLowerCase();
            return rows.filter(function(r) {
                return (r.label || '').toLowerCase().indexOf(q) !== -1;
            });
        };

        // ── Render map (country / territory) ───────────────
        var renderDistMap = async function() {
            document.getElementById('distChartWrap').style.display = 'none';
            document.getElementById('distMapWrap').style.display = 'block';

            // Territory tab uses country-level data with domestic/international coloring
            var rows = activeDistTab === 'territory' ? (distData.country || []) : getFilteredRows(activeDistTab);
            var series = document.getElementById('distChartSeries').value;
            var empty = document.getElementById('distEmpty');

            // Show/hide density section in settings panel (country only)
            var densitySection = document.getElementById('distDensitySection');
            if (densitySection) densitySection.style.display = activeDistTab === 'country' ? 'block' : 'none';

            if (!rows.length) {
                empty.style.display = 'block';
                document.getElementById('distMapWrap').style.display = 'none';
                return;
            }
            empty.style.display = 'none';
            ensureMap();
            setTimeout(function() {
                distLeafletMap.invalidateSize();
            }, 60);

            if (activeDistTab === 'country') {
                const wilayahArea = document.getElementById('wilayahChartArea');
                if (wilayahArea) wilayahArea.style.display = 'none';
                await renderChoropleth(rows, series);
            } else if (activeDistTab === 'territory') {
                await renderDomesticIntlChoropleth(rows, series);
                renderWilayahChart();
            } else {
                renderBubbles(rows, series);
            }
        };

        var renderDist = function() {
            var mapMode = isMapTab(activeDistTab);
            settingsBtn.classList.toggle('visible', mapMode);
            document.querySelectorAll('.dist-wilayah-ctrl').forEach(function(el) {
                el.style.display = activeDistTab === 'territory' ? '' : 'none';
            });
            document.querySelectorAll('.dist-bar-ctrl').forEach(function(el) {
                el.style.display = isDistBarLikeTab(activeDistTab) ? '' : 'none';
            });
            if (!mapMode) {
                settingsPanel.classList.remove('open');
                settingsBtn.classList.remove('active');
                if (wilayahChart) {
                    wilayahChart.destroy();
                    wilayahChart = null;
                }
                document.getElementById('wilayahChartArea').style.display = 'none';
                renderDistChart();
            } else {
                renderDistMap();
            }
        };

        document.querySelectorAll('.dist-tab').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.dist-tab').forEach(function(b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');
                activeDistTab = btn.dataset.tab;
                var searchEl = document.getElementById('distMapSearch');
                if (searchEl) searchEl.value = '';
                searchQuery = '';
                renderDist();
            });
        });

        document.getElementById('distChartSeries').addEventListener('change', renderDist);

        ['distWilayahChartType', 'distWilayahSort', 'distWilayahLabel'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('change', function() {
                if (activeDistTab === 'territory') renderWilayahChart();
            });
        });

        ['distBarChartType', 'distBarSort', 'distBarLabel'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('change', function() {
                if (isDistBarLikeTab(activeDistTab)) renderDistChart();
            });
        });

        document.getElementById('distMapSearch').addEventListener('input', function() {
            searchQuery = this.value.trim();
            if (isMapTab(activeDistTab)) renderDistMap();
        });

        renderDist();

        // ── Subject distribution chart ──────────────────────
        const broadSubjectData = @json($broadSubjectStats);
        const specificSubjectData = @json($specificSubjectStats);

        const BROAD_COLORS = ['#8b5cf6', '#3b82f6', '#10b981', '#06b6d4', '#F37021'];

        let subjectChart;
        let activeSubjectTab = 'broad';

        const SUBJECT_BAR_HEIGHTS = {
            broad: 240,
            specific: 520
        };
        const SUBJECT_WC_HEIGHT = 400;

        const getSubjectVal = (r, series) =>
            series === 'academic' ? Number(r.academic) : series === 'employer' ? Number(r.employer) : Number(r.total);

        const getSubjectRows = (limitBar) => {
            const sort = document.getElementById('subjectChartSort').value;
            const series = document.getElementById('subjectChartSeries').value;
            let raw = activeSubjectTab === 'broad' ? [...broadSubjectData] : [...specificSubjectData];

            if (sort !== 'default') {
                raw.sort((a, b) => sort === 'desc' ?
                    getSubjectVal(b, series) - getSubjectVal(a, series) :
                    getSubjectVal(a, series) - getSubjectVal(b, series));
            }
            // Bar/Line: cap at 15 for specific; Card/Wordcloud: show all
            if (limitBar && activeSubjectTab === 'specific') raw = raw.slice(0, 15);
            return raw;
        };

        const destroySubjectChart = () => {
            if (subjectChart) {
                subjectChart.destroy();
                subjectChart = null;
            }
        };


        const renderSubjectBar = (rows, series, chartType, labelMode) => {
            const wrap = document.getElementById('subjectChartWrap');
            wrap.style.height = SUBJECT_BAR_HEIGHTS[activeSubjectTab] + 'px';
            wrap.style.display = 'block';
            document.getElementById('subjectCardGrid').style.display = 'none';

            const lineOpts = chartType === 'line' ? {
                fill: false,
                tension: .32,
                pointRadius: 3,
                pointHoverRadius: 5
            } : {
                borderRadius: 4,
                borderSkipped: false
            };

            const ds = (key, label, color) => ({
                label,
                data: rows.map(r => Number(r[key])),
                backgroundColor: chartType === 'line' ? color + '33' : color,
                borderColor: color,
                borderWidth: chartType === 'line' ? 2 : 0,
                ...lineOpts,
            });

            let datasets;
            if (series === 'academic') datasets = [ds('academic', 'Academic', '#3b82f6')];
            else if (series === 'employer') datasets = [ds('employer', 'Employer', '#F37021')];
            else datasets = [ds('academic', 'Academic', '#3b82f6'), ds('employer', 'Employer', '#F37021')];

            destroySubjectChart();
            subjectChart = new Chart(document.getElementById('subjectChart'), {
                type: chartType === 'line' ? 'line' : 'bar',
                data: {
                    labels: rows.map(r => truncate(r.label, 40)),
                    datasets
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: isExportCapture ? false : undefined,
                    layout: {
                        padding: {
                            right: 20
                        }
                    },
                    plugins: {
                        percentLabelPlugin: {
                            mode: labelMode
                        },
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    family: 'Montserrat',
                                    size: 11,
                                    weight: 600
                                },
                                boxWidth: 10
                            }
                        },
                        tooltip: {
                            callbacks: {
                                title: (items) => {
                                    const r = rows[items[0].dataIndex];
                                    return r ? r.label : '';
                                },
                                afterBody: (items) => {
                                    const r = rows[items[0].dataIndex];
                                    return r ? [`Total: ${r.total}`] : [];
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: {
                                color: '#eef2f7'
                            },
                            ticks: {
                                font: {
                                    family: 'Montserrat',
                                    size: 10
                                },
                                precision: 0
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: 'Montserrat',
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        };

        const renderSubjectWordcloud = (rows, series, labelMode) => {
            const wrap = document.getElementById('subjectChartWrap');
            wrap.style.height = SUBJECT_WC_HEIGHT + 'px';
            wrap.style.display = 'block';
            document.getElementById('subjectCardGrid').style.display = 'none';

            const vals = rows.map(r => getSubjectVal(r, series));
            const totalVal = vals.reduce((s, v) => s + v, 0);

            const colors = activeSubjectTab === 'broad' ?
                rows.map((_, i) => BROAD_COLORS[i % BROAD_COLORS.length]) :
                rows.map(r => {
                    if (series === 'academic') return '#3b82f6';
                    if (series === 'employer') return '#F37021';
                    const ratio = Number(r.total) > 0 ? Number(r.academic) / Number(r.total) : 0.5;
                    return ratio > 0.65 ? '#3b82f6' : ratio < 0.35 ? '#F37021' : '#8b5cf6';
                });

            destroySubjectChart();
            subjectChart = new Chart(document.getElementById('subjectChart'), {
                type: 'wordCloud',
                data: {
                    labels: rows.map(r => r.label),
                    datasets: [{
                        label: 'Subjects',
                        data: vals,
                        color: colors,
                        hoverColor: '#F37021',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        wcValuePlugin: {
                            mode: labelMode,
                            rows,
                            vals,
                            total: totalVal
                        },
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                title: (ctx) => {
                                    const r = rows[ctx.dataIndex];
                                    return r ? r.label : '';
                                },
                                label: (ctx) => {
                                    const r = rows[ctx.dataIndex];
                                    return r ? [`Academic: ${r.academic}`, `Employer: ${r.employer}`,
                                        `Total: ${r.total}`
                                    ] : [];
                                }
                            }
                        }
                    },
                    elements: {
                        word: {
                            minFontSize: activeSubjectTab === 'broad' ? 18 : 10,
                            maxFontSize: activeSubjectTab === 'broad' ? 52 : 40,
                            fontFamily: 'Montserrat, sans-serif',
                            fontStyle: 'normal',
                            fontWeight: '700',
                            padding: 4,
                            rotate: 0,
                            rotationSteps: 1,
                            shrinkToFit: true,
                            fit: true,
                        }
                    }
                }
            });
        };

        const renderSubjectCards = (rows, series) => {
            document.getElementById('subjectChartWrap').style.display = 'none';
            const grid = document.getElementById('subjectCardGrid');
            grid.style.display = 'flex';

            const mainColor = series === 'academic' ? '#3b82f6' : '#F37021';
            const isBroad = activeSubjectTab === 'broad';

            grid.innerHTML = rows.map((r, i) => {
                const mainVal = getSubjectVal(r, series);
                const acad = Number(r.academic),
                    empl = Number(r.employer),
                    tot = Number(r.total);
                const acadPct = tot > 0 ? Math.round(acad / tot * 100) : 0;
                const color = isBroad ? BROAD_COLORS[i % BROAD_COLORS.length] : mainColor;

                const metaHtml = series === 'all' ?
                    `<span class="subj-card-acad">A: ${acad}</span><span class="subj-card-empl">E: ${empl}</span>` :
                    `<span style="color:#64748b;font-size:.66rem;">dari total ${tot}</span>`;

                return `<div class="subj-card">
                    <div class="subj-card-name">${r.label}</div>
                    <div class="subj-card-total" style="color:${color};">${mainVal}</div>
                    <div class="subj-card-meta">${metaHtml}</div>
                    <div class="subj-card-bar">
                        <div class="subj-card-bar-fill" style="width:${acadPct}%;background:${isBroad ? color : 'linear-gradient(90deg,#3b82f6,#F37021)'};"></div>
                    </div>
                </div>`;
            }).join('');
        };

        const renderSubjectChart = () => {
            const chartType = document.getElementById('subjectChartType').value;
            const series = document.getElementById('subjectChartSeries').value;
            const labelMode = document.getElementById('subjectChartLabel').value;
            const empty = document.getElementById('subjectEmpty');
            const isBarLine = chartType === 'bar' || chartType === 'line';
            const isCard = chartType === 'card';

            document.getElementById('subjectSortControl').style.visibility = isBarLine ? 'visible' : 'hidden';
            document.getElementById('subjectLabelControl').style.visibility = isCard ? 'hidden' : 'visible';

            const rows = getSubjectRows(isBarLine);

            if (!rows.length) {
                empty.style.display = 'block';
                document.getElementById('subjectChartWrap').style.display = 'none';
                document.getElementById('subjectCardGrid').style.display = 'none';
                destroySubjectChart();
                return;
            }
            empty.style.display = 'none';

            if (isCard) {
                destroySubjectChart();
                renderSubjectCards(rows, series);
            } else if (chartType === 'wordcloud') {
                renderSubjectWordcloud(rows, series, labelMode);
            } else {
                renderSubjectBar(rows, series, chartType, labelMode);
            }
        };

        document.querySelectorAll('.subj-tab').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.subj-tab').forEach(function(b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');
                activeSubjectTab = btn.dataset.stab;
                renderSubjectChart();
            });
        });

        ['subjectChartType', 'subjectChartSeries', 'subjectChartSort', 'subjectChartLabel'].forEach(function(id) {
            document.getElementById(id).addEventListener('change', renderSubjectChart);
        });

        renderSubjectChart();

        // Dismiss page loader after charts are ready
        (function() {
            const l = document.getElementById('adb-page-loader');
            if (!l) return;
            l.classList.add('adb-loader-done');
            setTimeout(function() {
                l.remove();
            }, 400);
        })();
    </script>

    <script>
        async function exportDashboardPdf() {
            const btn = document.getElementById('pdfExportBtn');
            const label = document.getElementById('pdfBtnLabel');
            const icon = document.getElementById('pdfBtnIcon');
            const orig = label.textContent;
            btn.disabled = true;
            label.textContent = '...';
            icon.style.opacity = '.4';

            // Open (or reuse) the target tab synchronously (within the click's user-gesture
            // window) so the browser doesn't block the later form submit as a new popup.
            // NOTE: in some environments (sandboxed webviews, strict popup policies) this
            // call falls back to returning the CURRENT window instead of a real new one — so
            // its document must never be written to here, or it wipes out this very page.
            const exportWindow = window.open('', 'sipeerPdfExportWindow');

            showExportOverlay();

            try {
                await prepareAndSubmitPdfExport(exportWindow);
            } finally {
                isExportCapture = false;
                hideExportOverlay();
                btn.disabled = false;
                label.textContent = orig;
                icon.style.opacity = '';
            }
        }

        // Renders a small progress UI (illustration + bar) as an overlay on top of the
        // CURRENT dashboard page — safe regardless of whether the popup above is a real
        // separate window or a self-fallback, since it never touches the popup's document.
        function showExportOverlay() {
            if (document.getElementById('sp-overlay')) return;
            const overlay = document.createElement('div');
            overlay.id = 'sp-overlay';
            overlay.style.cssText =
                'position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,.45);font-family:Arial,Helvetica,sans-serif;';
            overlay.innerHTML = `
  <style>
    #sp-overlay .sp-card { background:#fff; border-radius:12px; padding:32px 40px; text-align:center; box-shadow:0 4px 24px rgba(15,23,42,.2); width:320px; }
    #sp-overlay .sp-bars rect { animation: sp-grow 1.1s ease-in-out infinite; transform-origin: bottom; }
    #sp-overlay .sp-bars rect:nth-child(1) { animation-delay: 0s; }
    #sp-overlay .sp-bars rect:nth-child(2) { animation-delay: .15s; }
    #sp-overlay .sp-bars rect:nth-child(3) { animation-delay: .3s; }
    #sp-overlay .sp-bars rect:nth-child(4) { animation-delay: .45s; }
    @keyframes sp-grow { 0%, 100% { transform: scaleY(.35); } 50% { transform: scaleY(1); } }
    #sp-overlay .sp-title { margin:18px 0 4px; font-size:14.5px; font-weight:700; color:#1e293b; }
    #sp-overlay .sp-status { font-size:12px; color:#64748b; min-height:16px; margin-bottom:14px; }
    #sp-overlay .sp-track { background:#eef2f7; border-radius:99px; height:8px; overflow:hidden; }
    #sp-overlay .sp-fill { background:linear-gradient(90deg,#F37021,#fb923c); height:100%; width:0%; border-radius:99px; transition:width .35s ease; }
    #sp-overlay .sp-pct { margin-top:8px; font-size:11.5px; font-weight:700; color:#F37021; }
    #sp-overlay .sp-note { margin-top:14px; font-size:10.5px; color:#94a3b8; }
  </style>
  <div class="sp-card">
    <svg width="88" height="72" viewBox="0 0 88 72" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect x="6" y="4" width="60" height="64" rx="6" fill="#fff7f0" stroke="#F37021" stroke-width="2"/>
      <rect x="16" y="14" width="40" height="4" rx="2" fill="#fdba8c"/>
      <g class="sp-bars">
        <rect x="16" y="46" width="7" height="14" rx="1.5" fill="#3b82f6"/>
        <rect x="27" y="38" width="7" height="22" rx="1.5" fill="#F37021"/>
        <rect x="38" y="30" width="7" height="30" rx="1.5" fill="#3b82f6"/>
        <rect x="49" y="42" width="7" height="18" rx="1.5" fill="#F37021"/>
      </g>
      <circle cx="70" cy="54" r="16" fill="#fff" stroke="#e2e8f0" stroke-width="2"/>
      <path d="M70 44v10l7 5" stroke="#F37021" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <div class="sp-title">{{ __('app.pdf_preparing') }}</div>
    <div class="sp-status" id="sp-status">Memuat data ringkasan...</div>
    <div class="sp-track"><div class="sp-fill" id="sp-fill"></div></div>
    <div class="sp-pct" id="sp-pct">0%</div>
    <div class="sp-note">Mohon jangan tutup halaman ini</div>
  </div>`;
            document.body.appendChild(overlay);
        }

        function hideExportOverlay() {
            const overlay = document.getElementById('sp-overlay');
            if (overlay) overlay.remove();
        }

        function setExportProgress(win, percent, status) {
            try {
                const fill = document.getElementById('sp-fill');
                const pct = document.getElementById('sp-pct');
                const statusEl = document.getElementById('sp-status');
                if (fill) fill.style.width = percent + '%';
                if (pct) pct.textContent = percent + '%';
                if (statusEl && status) statusEl.textContent = status;
            } catch (e) {}
        }

        async function prepareAndSubmitPdfExport(exportWindow) {
            function getChartImg(canvasId) {
                const el = document.getElementById(canvasId);
                if (!el) return '';
                const chart = (typeof Chart !== 'undefined') ? Chart.getChart(el) : null;
                if (!chart) return '';
                try {
                    return chart.toBase64Image('image/png', 1.0);
                } catch (e) {
                    return '';
                }
            }

            // A missing hidden-input must never abort the whole capture chain — one bad
            // element would otherwise throw, reject the async function, and silently drop
            // every chart captured after it (this is what caused charts to randomly go missing).
            function setInputValue(id, val) {
                const el = document.getElementById(id);
                if (el) el.value = val;
            }

            // Disable Chart.js animation for every re-render triggered below, otherwise
            // toBase64Image() can grab a mid-animation frame (short/empty bars) —
            // worse when the export window steals focus and the browser throttles rAF.
            isExportCapture = true;

            // If any capture step below throws unexpectedly, still submit with whatever was
            // captured so far instead of leaving the popup stuck on "please wait" forever.
            try {
                setExportProgress(exportWindow, 5, 'Menyiapkan data ringkasan...');

                setInputValue('chartFacInput', getChartImg('facChart'));
                setInputValue('chartTypeInput', getChartImg('typeChart'));
                setInputValue('chartSubjectInput', getChartImg('subjectChart'));

                const savedTab = activeDistTab;
                const savedDistTabControls = {
                    type: document.getElementById('distBarChartType') ? document.getElementById('distBarChartType')
                        .value : '',
                    sort: document.getElementById('distBarSort') ? document.getElementById('distBarSort').value :
                        '',
                    label: document.getElementById('distBarLabel') ? document.getElementById('distBarLabel').value :
                        '',
                    series: document.getElementById('distChartSeries') ? document.getElementById('distChartSeries')
                        .value : '',
                };

                async function captureDistBarTab(tab, inputId) {
                    const tabBtn = document.querySelector('.dist-tab[data-tab="' + tab + '"]');
                    const input = document.getElementById(inputId);
                    if (!tabBtn || !input) return;

                    const typeSel = document.getElementById('distBarChartType');
                    const sortSel = document.getElementById('distBarSort');
                    const labelSel = document.getElementById('distBarLabel');
                    const seriesSel = document.getElementById('distChartSeries');
                    if (typeSel) typeSel.value = 'bar';
                    if (sortSel) sortSel.value = 'default';
                    if (labelSel) labelSel.value = 'value';
                    if (seriesSel) seriesSel.value = 'all';

                    tabBtn.click();
                    renderDistChart();
                    await new Promise(r => setTimeout(r, 400));
                    input.value = getChartImg('distChart');
                }

                await captureDistBarTab('department', 'chartDistDepartmentInput');
                setExportProgress(exportWindow, 10, 'Mengambil grafik Departemen...');
                await captureDistBarTab('institution', 'chartDistInstitutionInput');
                setExportProgress(exportWindow, 15, 'Mengambil grafik Institusi...');
                await captureDistBarTab('job_title', 'chartDistJobTitleInput');
                setExportProgress(exportWindow, 20, 'Mengambil grafik Job Title...');
                await captureDistBarTab('position', 'chartDistPositionInput');
                setExportProgress(exportWindow, 25, 'Mengambil grafik Posisi...');
                await captureDistBarTab('industry', 'chartDistIndustryInput');
                setExportProgress(exportWindow, 30, 'Mengambil grafik Industri...');
                await captureDistBarTab('company', 'chartDistCompanyInput');
                setExportProgress(exportWindow, 35, 'Mengambil grafik Perusahaan...');

                const savedSubjectTab = activeSubjectTab;
                const subjectTypeSelect = document.getElementById('subjectChartType');
                const subjectSeriesSelect = document.getElementById('subjectChartSeries');
                const subjectSortSelect = document.getElementById('subjectChartSort');
                const subjectLabelSelect = document.getElementById('subjectChartLabel');
                const savedSubjectControls = {
                    type: subjectTypeSelect ? subjectTypeSelect.value : '',
                    series: subjectSeriesSelect ? subjectSeriesSelect.value : '',
                    sort: subjectSortSelect ? subjectSortSelect.value : '',
                    label: subjectLabelSelect ? subjectLabelSelect.value : '',
                };

                async function captureSubjectTab(tab) {
                    const tabBtn = document.querySelector('.subj-tab[data-stab="' + tab + '"]');
                    if (!tabBtn) return '';

                    if (subjectTypeSelect) subjectTypeSelect.value = 'bar';
                    if (subjectSeriesSelect) subjectSeriesSelect.value = 'all';
                    if (subjectSortSelect) subjectSortSelect.value = tab === 'specific' ? 'desc' : 'default';
                    if (subjectLabelSelect) subjectLabelSelect.value = 'value';

                    tabBtn.click();
                    renderSubjectChart();
                    await new Promise(r => setTimeout(r, 450));

                    return getChartImg('subjectChart');
                }

                setInputValue('chartSubjectBroadInput', await captureSubjectTab('broad'));
                setExportProgress(exportWindow, 45, 'Mengambil grafik Bidang Studi (Umum)...');
                setInputValue('chartSubjectSpecificInput', await captureSubjectTab('specific'));
                setExportProgress(exportWindow, 55, 'Mengambil grafik Bidang Studi (Spesifik)...');

                // Capture two Leaflet maps by switching tabs
                async function captureDistMapTab(tab) {
                    const tabBtn = document.querySelector('.dist-tab[data-tab="' + tab + '"]');
                    if (!tabBtn) return '';
                    tabBtn.click();
                    await new Promise(r => setTimeout(r, 2500));
                    try {
                        const mapEl = document.getElementById('distMap');
                        if (mapEl && typeof html2canvas !== 'undefined') {
                            const c = await html2canvas(mapEl, {
                                useCORS: true,
                                allowTaint: true,
                                scale: 1.5,
                                backgroundColor: '#f8fafc',
                            });
                            return c.toDataURL('image/png');
                        }
                    } catch (e) {}
                    return '';
                }

                setExportProgress(exportWindow, 60, 'Mengambil peta sebaran internasional...');
                const mapIntlImg = await captureDistMapTab('country');
                setInputValue('chartMapIntlInput', mapIntlImg);
                setExportProgress(exportWindow, 80, 'Mengambil peta sebaran domestik...');
                setInputValue('chartMapDomesticInput', await captureDistMapTab('territory'));
                setExportProgress(exportWindow, 96, 'Menyelesaikan laporan...');
                // Keep single map fallback as the intl map
                setInputValue('chartMapInput', mapIntlImg);

                // Restore original tab + dist bar controls
                const distBarTypeSel = document.getElementById('distBarChartType');
                const distBarSortSel = document.getElementById('distBarSort');
                const distBarLabelSel = document.getElementById('distBarLabel');
                const distSeriesSel = document.getElementById('distChartSeries');
                if (distBarTypeSel && savedDistTabControls.type) distBarTypeSel.value = savedDistTabControls.type;
                if (distBarSortSel && savedDistTabControls.sort) distBarSortSel.value = savedDistTabControls.sort;
                if (distBarLabelSel && savedDistTabControls.label) distBarLabelSel.value = savedDistTabControls.label;
                if (distSeriesSel && savedDistTabControls.series) distSeriesSel.value = savedDistTabControls.series;

                const restoreBtn = document.querySelector('.dist-tab[data-tab="' + savedTab + '"]');
                if (restoreBtn) restoreBtn.click();

                if (subjectTypeSelect && savedSubjectControls.type) subjectTypeSelect.value = savedSubjectControls.type;
                if (subjectSeriesSelect && savedSubjectControls.series) subjectSeriesSelect.value = savedSubjectControls
                    .series;
                if (subjectSortSelect && savedSubjectControls.sort) subjectSortSelect.value = savedSubjectControls.sort;
                if (subjectLabelSelect && savedSubjectControls.label) subjectLabelSelect.value = savedSubjectControls
                    .label;
                const restoreSubjectBtn = document.querySelector('.subj-tab[data-stab="' + savedSubjectTab + '"]');
                if (restoreSubjectBtn) restoreSubjectBtn.click();
                renderSubjectChart();
            } catch (err) {
                console.error('PDF export capture failed, submitting with whatever was captured so far', err);
                setExportProgress(exportWindow, 100,
                    'Terjadi kendala saat mengambil sebagian grafik, tetap mengirim...');
            } finally {
                isExportCapture = false;
            }

            setExportProgress(exportWindow, 100, 'Mengirim ke server...');
            document.getElementById('pdfExportForm').submit();
        }
    </script>
</x-app-layout>
