<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PT X | LOGIN</title>

    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('font-awesome/css/font-awesome.css')}}" rel="stylesheet">

    <link href="{{asset('css/animate.css')}}" rel="stylesheet">
    <link href="{{asset('css/style.css')}}" rel="stylesheet">

    <style>
        body.gray-bg {
            background-color: #f3f3f4 !important;
        }
        .middle-box-kp {
            width: 330px !important;
            max-width: 95% !important;
            margin: 30px auto !important;
            padding: 20px;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        .qa-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            margin-top: 15px;
            text-align: left;
        }
        .qa-btn-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }
        .qa-btn-item {
            display: block;
            padding: 5px 6px;
            border-radius: 4px;
            text-decoration: none !important;
            overflow: hidden;
            text-align: left;
            transition: all 0.15s ease-in-out;
            line-height: 1.2;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            box-sizing: border-box;
        }
        .qa-btn-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }
        .qa-btn-creator {
            border-color: #86efac;
            color: #15803d;
        }
        .qa-btn-creator:hover {
            background: #f0fdf4;
            border-color: #22c55e;
            color: #166534;
        }
        .qa-btn-reviewer {
            border-color: #7dd3fc;
            color: #0369a1;
        }
        .qa-btn-reviewer:hover {
            background: #f0f9ff;
            border-color: #0284c7;
            color: #075985;
        }
        .qa-btn-approver {
            border-color: #fed7aa;
            color: #c2410c;
        }
        .qa-btn-approver:hover {
            background: #fff7ed;
            border-color: #f97316;
            color: #9a3412;
        }
        .qa-btn-approver-dfmea {
            border-color: #bae6fd;
            color: #0369a1;
        }
        .qa-btn-approver-dfmea:hover {
            background: #f0f9ff;
            border-color: #0284c7;
            color: #075985;
        }
        .qa-btn-approver-qcpc {
            border-color: #bbf7d0;
            color: #15803d;
        }
        .qa-btn-approver-qcpc:hover {
            background: #f0fdf4;
            border-color: #16a34a;
            color: #14532d;
        }
        .qa-btn-admin {
            border-color: #cbd5e1;
            color: #475569;
        }
        .qa-btn-admin:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #1e293b;
        }
        .qa-role-title {
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .qa-role-sub {
            font-size: 9px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            padding-left: 14px;
            margin-top: 1px;
        }
        /* Segmented Tabs */
        .qa-tabs-nav {
            display: flex;
            background: #e2e8f0;
            border-radius: 5px;
            padding: 2px;
            margin-bottom: 8px;
            gap: 2px;
        }
        .btn-tab-mod {
            flex: 1;
            border: none;
            background: transparent;
            color: #64748b;
            font-weight: 600;
            font-size: 10px;
            padding: 4px 2px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.15s ease;
            text-align: center;
            outline: none !important;
        }
        .btn-tab-mod.active {
            background: #ffffff;
            color: #1e293b;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body class="gray-bg">
    <div class="middle-box-kp animated fadeInDown">
        <div>
            @if (session()->has('success'))
            <div class="alert alert-success py-1 px-2 mb-2 text-left" style="font-size: 11px;">
                {{session('success')}}
            </div>
            @endif
            <div>
                <img src="{{asset('image/ajilogo.png')}}" alt="logo" width="90">
            </div>
            <h3 style="margin-bottom: 2px; font-weight: 800; color: #1e293b;">PT X</h3>
            <p class="text-muted" style="font-size: 10px; font-weight: 700; letter-spacing: 1px; margin-bottom: 15px;">TECHNICAL DOCUMENT SYSTEM</p>

            <form class="m-t" role="form" method="post" action="{{route('login.perform')}}">
                @csrf
                <input type="hidden" name="redirect" value="{{ request('redirect') ?? session('url.intended') }}">
                <div class="form-group mb-2">
                    <input type="text" class="form-control form-control-sm @error('username') is-invalid @enderror" name="username" placeholder="Username" required style="font-size: 12px; height: 34px;">
                    @error('username') 
                    <div class="text-danger text-left mt-1" style="font-size: 10px;">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                <div class="form-group mb-2">
                    <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" name="password" placeholder="Password" required style="font-size: 12px; height: 34px;">
                    @error('password') 
                    <div class="text-danger text-left mt-1" style="font-size: 10px;">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                @error('main_alert') 
                    <div class="alert alert-danger py-1 px-2 text-left mb-2" style="font-size: 11px;">
                        {{$message}}
                    </div>
                @enderror
                <button type="submit" class="btn btn-info block full-width mb-1" style="background-color:#225879; font-size: 12px; height: 34px; font-weight: 600;">Login</button>
                <div class="text-center">
                    <a href="{{ route('forget.password.get') }}"><small style="font-size: 11px;">Forgot password?</small></a>
                </div>
            </form>

            {{-- QUICK ACCESS LOGIN KHUSUS SIDANG KP (1-CLICK BYPASS) --}}
            <div class="qa-box">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; border-bottom:1px solid #e2e8f0; padding-bottom:4px;">
                    <span style="font-weight:700; font-size:11px; color:#1e293b;">
                        <i class="fa fa-bolt text-warning" style="margin-right:3px;"></i> Quick Access (Sidang)
                    </span>
                    <span class="badge badge-primary" style="font-size:9px; background-color:#2563eb; padding:2px 5px;">1-Click</span>
                </div>
                
                {{-- SEGMENTED TABS PILIH MODUL --}}
                <div style="font-size:9px; font-weight:700; color:#64748b; margin-top:2px; margin-bottom:4px; text-transform:uppercase; letter-spacing:0.5px;">
                    Pilih Modul Dokumen:
                </div>
                <div class="qa-tabs-nav">
                    <button type="button" class="btn-tab-mod active" onclick="switchModTab('dfmea', this)">
                        DFMEA (2)
                    </button>
                    <button type="button" class="btn-tab-mod" onclick="switchModTab('pfmea', this)">
                        PFMEA (6)
                    </button>
                    <button type="button" class="btn-tab-mod" onclick="switchModTab('qcpc', this)">
                        QCPC (2)
                    </button>
                </div>

                {{-- 1. TAB DFMEA: Pembuat Design Eng, Reviewer, dan 2 Approval --}}
                <div id="tab-dfmea" class="qa-tab-panel">
                    <div style="font-size:9px; font-weight:700; color:#15803d; margin-bottom:3px; text-transform:uppercase; letter-spacing:0.5px;">
                        Pembuat & Reviewer DFMEA:
                    </div>
                    <div class="qa-btn-grid mb-2">
                        <a href="{{ url('/bypass/creator_dfmea') }}" class="qa-btn-item qa-btn-creator" title="Budi Santoso (Design Engineer)">
                            <div class="qa-role-title">
                                <i class="fa fa-pencil" style="font-size:10px; width:10px;"></i> Pembuat DFMEA
                            </div>
                            <div class="qa-role-sub">Budi Santoso</div>
                        </a>

                        <a href="{{ url('/bypass/reviewer1') }}" class="qa-btn-item qa-btn-reviewer" title="Hendra Gunawan (Technical Reviewer)">
                            <div class="qa-role-title">
                                <i class="fa fa-eye" style="font-size:10px; width:10px;"></i> Reviewer 1
                            </div>
                            <div class="qa-role-sub">Hendra Gunawan</div>
                        </a>
                    </div>

                    <div style="font-size:9px; font-weight:700; color:#0369a1; margin-top:4px; margin-bottom:3px; text-transform:uppercase; letter-spacing:0.5px;">
                        Approval DFMEA (1 - 2):
                    </div>
                    <div class="qa-btn-grid mb-1">
                        <a href="{{ url('/bypass/approver1') }}" class="qa-btn-item qa-btn-approver-dfmea" title="Tahap 1: Checker (Dedy Sukma - SPV PE)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 1
                            </div>
                            <div class="qa-role-sub">Dedy Sukma (PE)</div>
                        </a>

                        <a href="{{ url('/bypass/approver6') }}" class="qa-btn-item qa-btn-approver-dfmea" title="Tahap 2: Final Approval (Bambang Sutrisno - Dept Head PE)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 2
                            </div>
                            <div class="qa-role-sub">Bambang S. (Dept Head)</div>
                        </a>
                    </div>
                    <div style="font-size:9px; color:#0369a1; background:#f0f9ff; border:1px solid #e0f2fe; border-radius:4px; padding:3px 6px; margin-top:4px; margin-bottom:4px; text-align:center;">
                        <i class="fa fa-info-circle"></i> DFMEA: Dibuat Budi Santoso, disetujui Dedy Sukma & Bambang Sutrisno
                    </div>
                </div>

                {{-- 2. TAB PFMEA: Pembuat PE, Reviewer, dan 6 Approval --}}
                <div id="tab-pfmea" class="qa-tab-panel" style="display: none;">
                    <div style="font-size:9px; font-weight:700; color:#15803d; margin-bottom:3px; text-transform:uppercase; letter-spacing:0.5px;">
                        Pembuat & Reviewer PFMEA:
                    </div>
                    <div class="qa-btn-grid mb-2">
                        <a href="{{ url('/bypass/creator_pfmea') }}" class="qa-btn-item qa-btn-creator" title="Agil Pratama (Process Engineer)">
                            <div class="qa-role-title">
                                <i class="fa fa-pencil" style="font-size:10px; width:10px;"></i> Pembuat PFMEA
                            </div>
                            <div class="qa-role-sub">Agil Pratama</div>
                        </a>

                        <a href="{{ url('/bypass/reviewer1') }}" class="qa-btn-item qa-btn-reviewer" title="Hendra Gunawan (Technical Reviewer)">
                            <div class="qa-role-title">
                                <i class="fa fa-eye" style="font-size:10px; width:10px;"></i> Reviewer 1
                            </div>
                            <div class="qa-role-sub">Hendra Gunawan</div>
                        </a>
                    </div>

                    <div style="font-size:9px; font-weight:700; color:#c2410c; margin-top:4px; margin-bottom:3px; text-transform:uppercase; letter-spacing:0.5px;">
                        Approval PFMEA (1 - 6):
                    </div>
                    <div class="qa-btn-grid mb-2">
                        <a href="{{ url('/bypass/approver1') }}" class="qa-btn-item qa-btn-approver" title="Tahap 1: Dedy Sukma (Section Head PEME)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 1
                            </div>
                            <div class="qa-role-sub">Dedy Sukma (PE)</div>
                        </a>

                        <a href="{{ url('/bypass/approver2') }}" class="qa-btn-item qa-btn-approver" title="Tahap 2: Jakaria (Section Head Produksi)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 2
                            </div>
                            <div class="qa-role-sub">Jakaria (Produksi)</div>
                        </a>

                        <a href="{{ url('/bypass/approver3') }}" class="qa-btn-item qa-btn-approver" title="Tahap 3: Riky Sutriadi (Section Head PPIC)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 3
                            </div>
                            <div class="qa-role-sub">Riky Sutriadi (PPIC)</div>
                        </a>

                        <a href="{{ url('/bypass/approver4') }}" class="qa-btn-item qa-btn-approver" title="Tahap 4: Teguh Nur Tolib (Section Head QA)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 4
                            </div>
                            <div class="qa-role-sub">Teguh N. (QA)</div>
                        </a>

                        <a href="{{ url('/bypass/approver5') }}" class="qa-btn-item qa-btn-approver" title="Tahap 5: Ridwan Syarif (Dept. Head PE)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 5
                            </div>
                            <div class="qa-role-sub">Ridwan S. (PE Spv)</div>
                        </a>

                        <a href="{{ url('/bypass/approver6') }}" class="qa-btn-item qa-btn-approver" title="Tahap 6: Bambang Sutrisno (Dept. Head PEME Final)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 6
                            </div>
                            <div class="qa-role-sub">Bambang S. (Dept Head)</div>
                        </a>
                    </div>
                </div>

                {{-- 3. TAB QCPC: Pembuat QA Eng, Reviewer, dan 2 Approval --}}
                <div id="tab-qcpc" class="qa-tab-panel" style="display: none;">
                    <div style="font-size:9px; font-weight:700; color:#15803d; margin-bottom:3px; text-transform:uppercase; letter-spacing:0.5px;">
                        Pembuat & Reviewer QCPC:
                    </div>
                    <div class="qa-btn-grid mb-2">
                        <a href="{{ url('/bypass/creator_qcpc') }}" class="qa-btn-item qa-btn-creator" title="Siti Rahmawati (QA Engineer)">
                            <div class="qa-role-title">
                                <i class="fa fa-pencil" style="font-size:10px; width:10px;"></i> Pembuat QCPC
                            </div>
                            <div class="qa-role-sub">Siti Rahmawati</div>
                        </a>

                        <a href="{{ url('/bypass/reviewer1') }}" class="qa-btn-item qa-btn-reviewer" title="Hendra Gunawan (Technical Reviewer)">
                            <div class="qa-role-title">
                                <i class="fa fa-eye" style="font-size:10px; width:10px;"></i> Reviewer 1
                            </div>
                            <div class="qa-role-sub">Hendra Gunawan</div>
                        </a>
                    </div>

                    <div style="font-size:9px; font-weight:700; color:#15803d; margin-top:4px; margin-bottom:3px; text-transform:uppercase; letter-spacing:0.5px;">
                        Approval QCPC (1 - 2):
                    </div>
                    <div class="qa-btn-grid mb-1">
                        <a href="{{ url('/bypass/approver4') }}" class="qa-btn-item qa-btn-approver-qcpc" title="Tahap 1: Checker (Teguh Nur Tolib - SPV QA)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 1
                            </div>
                            <div class="qa-role-sub">Teguh N. (QA)</div>
                        </a>

                        <a href="{{ url('/bypass/approver6') }}" class="qa-btn-item qa-btn-approver-qcpc" title="Tahap 2: Final Approval (Bambang Sutrisno - Dept Head Quality)">
                            <div class="qa-role-title">
                                <i class="fa fa-check-circle" style="font-size:10px; width:10px;"></i> Approver 2
                            </div>
                            <div class="qa-role-sub">Bambang S. (Dept Head)</div>
                        </a>
                    </div>
                    <div style="font-size:9px; color:#15803d; background:#f0fdf4; border:1px solid #dcfce7; border-radius:4px; padding:3px 6px; margin-top:4px; margin-bottom:4px; text-align:center;">
                        <i class="fa fa-info-circle"></i> QCPC: Dibuat Siti Rahmawati, disetujui Teguh Nur Tolib & Bambang Sutrisno
                    </div>
                </div>

                {{-- Admin --}}
                <div style="margin-top:4px;">
                    <a href="{{ url('/bypass/admin') }}" class="qa-btn-item qa-btn-admin" title="System Administrator">
                        <div class="qa-role-title">
                            <i class="fa fa-cogs" style="font-size:10px; width:10px;"></i> System Administrator
                        </div>
                        <div class="qa-role-sub">Akses Penuh / Master (admin)</div>
                    </a>
                </div>
            </div>

            <p class="mt-3 mb-0" style="color: #94a3b8; font-size: 10px;">
                <small>PT X &copy; TECHNICAL DOCUMENT SYSTEM</small>
            </p>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{asset('js/jquery-3.1.1.min.js')}}"></script>
    <script src="{{asset('js/popper.min.js')}}"></script>
    <script src="{{asset('js/bootstrap.js')}}"></script>

    <script>
        function switchModTab(mod, btn) {
            var tabs = document.querySelectorAll('.btn-tab-mod');
            for (var i = 0; i < tabs.length; i++) {
                tabs[i].classList.remove('active');
            }
            btn.classList.add('active');

            document.getElementById('tab-pfmea').style.display = (mod === 'pfmea') ? 'block' : 'none';
            document.getElementById('tab-dfmea').style.display = (mod === 'dfmea') ? 'block' : 'none';
            document.getElementById('tab-qcpc').style.display = (mod === 'qcpc') ? 'block' : 'none';
        }
    </script>
</body>

</html>
