<div class="mission-show" dir="rtl" x-data>
    <style>
        .mission-show {
            color: #111;
            line-height: 1.8;
        }

        .mission-show * {
            box-sizing: border-box;
        }

        .mission-show .toolbar {
            max-width: 900px;
            margin: 20px auto;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .mission-show .toolbar a,
        .mission-show .toolbar button {
            border: 0;
            border-radius: 6px;
            background: #a52633;
            color: #fff;
            padding: 9px 18px;
            cursor: pointer;
            text-decoration: none;
        }

        .mission-paper {
            max-width: 900px;
            margin: 0 auto 30px;
            padding: 24px;
            background: white;
            border: 1px solid #cbd5e1;
            font-size: 13px;
        }

        .mission-paper .document-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 12px;
        }

        .mission-paper .document-header strong {
            font-size: 20px;
        }

        .mission-paper .document-meta {
            font-size: 11px;
            text-align: left;
        }

        .mission-paper .draft-notice {
            padding: 5px;
            margin-bottom: 10px;
            border: 1px dashed #777;
            text-align: center;
            font-weight: bold;
        }

        .mission-paper .document-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .mission-paper .document-table td,
        .mission-paper .document-table th {
            border: 1px solid #222;
            padding: 8px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .mission-paper .section-label {
            width: 95px;
            background: #f1f5f9;
            text-align: center;
            vertical-align: middle !important;
        }

        .mission-paper p {
            margin: 5px 0 9px;
        }

        .mission-paper .document-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 16px;
        }

        .mission-paper .approval-grid {
            display: flex;
            text-align: center;
        }

        .mission-paper .approval-grid>div {
            flex: 1;
            min-height: 75px;
            padding: 4px;
            border-left: 1px solid #777;
        }

        .mission-paper .approval-grid>div:last-child {
            border-left: 0;
        }

        .mission-paper .signature-placeholder {
            text-align: left;
            min-height: 35px;
            margin-top: 8px;
        }

        .mission-paper .preserve-lines {
            white-space: pre-line;
        }

        .mission-paper hr {
            margin: 9px 0;
            border: 0;
            border-top: 1px solid #aaa;
        }

        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        @media print {

            html,
            body {
                margin: 0 !important;
                padding: 0 !important;
            }

            body * {
                visibility: hidden !important;
            }

            .mission-show> :not(.mission-paper) {
                display: none !important;
            }

            .mission-show .mission-paper,
            .mission-show .mission-paper * {
                visibility: visible !important;
            }

            .mission-show .mission-paper {
                position: absolute;
                top: 0;
                right: 0;
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                border: 0;
                font-size: 9pt;
                line-height: 1.35;
            }

            .mission-show .mission-paper .document-table td,
            .mission-show .mission-paper .document-table th {
                padding: 4px 6px;
            }

            .mission-show .mission-paper p {
                margin: 2px 0 4px;
            }

            .mission-show .mission-paper .approval-grid>div {
                min-height: 0;
            }

            .mission-show .mission-paper .signature-placeholder {
                min-height: 0;
                margin-top: 4px;
            }

            .mission-show .mission-paper img {
                max-height: 42px !important;
                object-fit: contain;
            }

            .mission-show .mission-paper tr {
                break-inside: avoid;
            }
        }
    </style>

    <div class="toolbar">
        <a href="{{ route('missions.index') }}">
            فهرست درخواست‌ها
        </a>

        @if ($mission->status === 'draft')
            <a href="{{ route('missions.edit', $mission) }}">
                ویرایش پیش‌نویس
            </a>
        @endif

        {{-- <button type="button" x-on:click="window.printMissionDocument($root)">
            {{ $mission->status === 'draft' ? 'چاپ پیش‌نویس' : 'چاپ درخواست' }}
        </button> --}}
        <button type="button" onclick="window.printMissionA4(this)">
    {{ $mission->status === 'draft' ? 'چاپ پیش‌نویس' : 'چاپ درخواست' }}
</button>


    </div>

    @include('livewire.missions.partials.document')

    <div class="toolbar">
        @include('livewire.missions.partials.receive-form', [
            'mission' => $mission,
            'revision' => $revision,
        ])
    </div>

    {{-- @if ((int) $mission->requester_id === (int) auth()->id()) --}}
    @include('livewire.missions.partials.approval-tracking', [
        'mission' => $mission,
        'revision' => $revision,
    ])
    {{-- @endif --}}
</div>

</div>
