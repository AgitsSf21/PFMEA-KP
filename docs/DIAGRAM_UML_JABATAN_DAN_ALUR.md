# 📊 Kumpulan Kode UML: Struktur Jabatan & Alur Mutu Terintegrasi
**PT Astra Juoku Indonesia (Karawang Plant)**  
Topik Skripsi / R&D: *Rancang Bangun Sistem Mutu Terintegrasi (DFMEA - PFMEA - QCPC - PICA) Berbasis Web*

Dokumen ini berisi kode UML lengkap yang siap disalin (*copy-paste*) ke alat pembuat diagram online seperti:
1. **[PlantText (PlantUML Editor Online)](https://www.planttext.com/)** atau **[PlantUML Server](http://www.plantuml.com/plantuml/uml/)**
2. **[Mermaid Live Editor](https://mermaid.live/)**
3. **[draw.io (diagrams.net)](https://app.diagrams.net/)** (Menu: `Arrange` -> `Insert` -> `Advanced` -> `PlantUML` / `Mermaid`)

---

## 1. 🏢 Diagram Hierarki Organisasi & Jabatan (Top-to-Bottom)

Diagram ini menggambarkan tingkatan jabatan dari jajaran manajemen puncak (Direksi) hingga jajaran staf pelaksana di lingkungan PT Astra Juoku Indonesia yang terlibat langsung dalam sistem manajemen mutu manufaktur.

### A. Kode PlantUML (Salin ke PlantText / draw.io)
```plantuml
@startuml
skinparam handwritten false
skinparam roundcorner 8
skinparam shadowing false
skinparam defaultFontName "Helvetica"
skinparam rectangle {
    BackgroundColor #F8FAFC
    BorderColor #64748B
    FontColor #0F172A
}

title Struktur Hierarki Organisasi & Jabatan Terkait Sistem Mutu\nPT Astra Juoku Indonesia (Karawang Plant)

rectangle "<b>Dewan Direksi & Manajemen Puncak</b>\nPresident Director / Plant Director" as BOD #DBEAFE
rectangle "<b>Divisi Engineering & Manufaktur</b>\nDivision Head / Management Representative (MR)" as DIV #EFF6FF

BOD --> DIV

' Level Department Head
rectangle "<b>Product Engineering (PE)</b>\nDept Head: Antony" as PE_DEPT #E0E7FF
rectangle "<b>Production Engineering (PEME)</b>\nDept Head: Irfina Febianti" as PEME_DEPT #DCFCE7
rectangle "<b>Quality Assurance (QA)</b>\nDept Head: Agung Budiyanto" as QA_DEPT #FEF3C7
rectangle "<b>Produksi (Assembling)</b>\nDept Head Produksi" as PROD_DEPT #F1F5F9
rectangle "<b>PPIC (Material Control)</b>\nDept Head PPIC" as PPIC_DEPT #F1F5F9

DIV --> PE_DEPT
DIV --> PEME_DEPT
DIV --> QA_DEPT
DIV --> PROD_DEPT
DIV --> PPIC_DEPT

' Level Supervisor & Section Head
rectangle "<b>SPV / Section Head PE</b>\nRidwan Syarif / M. Ridwan\n<i>(Reviewer DFMEA)</i>" as PE_SPV #EEF2FF
rectangle "<b>Section Head PEME</b>\nDedy Sukma Saputra\n<i>(Checker PFMEA Step 1)</i>" as PEME_SEC #F0FDF4
rectangle "<b>Section Head QA / APQP</b>\nTeguh Nur Tolib\n<i>(Checker QCPC & Step 4 CFT)</i>" as QA_APQP_SEC #FFFBEB
rectangle "<b>Section Head QA Claim</b>\nMaulana Ahve Yunas\n<i>(Reviewer PICA Step 1)</i>" as QA_CLAIM_SEC #FFFBEB
rectangle "<b>Section Head Produksi</b>\nJakaria\n<i>(CFT Step 2)</i>" as PROD_SEC #F8FAFC
rectangle "<b>Section Head PPIC</b>\nRiky Sutriadi Putra\n<i>(CFT Step 3)</i>" as PPIC_SEC #F8FAFC

PE_DEPT --> PE_SPV
PEME_DEPT --> PEME_SEC
QA_DEPT --> QA_APQP_SEC
QA_DEPT --> QA_CLAIM_SEC
PROD_DEPT --> PROD_SEC
PPIC_DEPT --> PPIC_SEC

' Level Engineer & Staff (Inisiator)
rectangle "<b>Design Engineer (PE)</b>\nAndreas, Yohanes, Andaru\n<i>(Creator DFMEA)</i>" as PE_STAFF #EEF2FF
rectangle "<b>Process Engineer (PEME)</b>\nHadiid Putra Lokananta\n<i>(Creator PFMEA)</i>" as PEME_STAFF #F0FDF4
rectangle "<b>QC / APQP Engineer</b>\nGhradika Asmara, M. Andika\n<i>(Creator QCPC)</i>" as QA_APQP_STAFF #FFFBEB
rectangle "<b>Quality Claim PIC</b>\nKurniawan Sandi, Juju Juhana\n<i>(Creator PICA)</i>" as QA_CLAIM_STAFF #FFFBEB
rectangle "<b>Leader / Operator Produksi</b>\nLantai Pabrik (Assembling)\n<i>(Pelaksana Kendali QCPC)</i>" as PROD_OP #F8FAFC
rectangle "<b>Staff PPIC / Material Planner</b>\nStaff Pengendalian Material & Part\n<i>(Kesiapan Pasokan Komponen)</i>" as PPIC_STAFF #F8FAFC

PE_SPV --> PE_STAFF
PEME_SEC --> PEME_STAFF
QA_APQP_SEC --> QA_APQP_STAFF
QA_CLAIM_SEC --> QA_CLAIM_STAFF
PROD_SEC --> PROD_OP
PPIC_SEC --> PPIC_STAFF

@enduml
```

### B. Kode Mermaid (Struktur Kolom Departemen Rapi - Tanpa Celah Kosong)
```mermaid
graph TD
    BOD["<b>Dewan Direksi & Manajemen Puncak</b><br/>President Director / Plant Director"]
    DIV["<b>Divisi Engineering & Manufaktur</b><br/>Division Head / Management Representative"]
    
    BOD --> DIV

    subgraph DEPT_PE ["1. Product Engineering (PE)"]
        PE_DEPT["<b>Dept Head PE</b><br/>Antony"]
        PE_SPV["<b>SPV / Section Head PE</b><br/>Ridwan Syarif / M. Ridwan"]
        PE_STAFF["<b>Design Engineer (Staff)</b><br/>Andreas, Yohanes, Andaru<br/><i>(Creator DFMEA)</i>"]
        PE_DEPT --> PE_SPV --> PE_STAFF
    end

    subgraph DEPT_PEME ["2. Production Engineering (PEME)"]
        PEME_DEPT["<b>Dept Head PEME</b><br/>Irfina Febianti"]
        PEME_SEC["<b>Section Head PEME</b><br/>Dedy Sukma Saputra"]
        PEME_STAFF["<b>Process Engineer (Staff)</b><br/>Hadiid Putra Lokananta<br/><i>(Creator PFMEA)</i>"]
        PEME_DEPT --> PEME_SEC --> PEME_STAFF
    end

    subgraph DEPT_PROD ["3. Departemen Produksi"]
        PROD_DEPT["<b>Dept Head Produksi</b><br/>Head of Production"]
        PROD_SEC["<b>Section Head Produksi</b><br/>Jakaria<br/><i>(CFT Step 2)</i>"]
        PROD_OP["<b>Leader & Operator Lini</b><br/>Lantai Perakitan Lampu<br/><i>(Pelaksana Kendali QCPC)</i>"]
        PROD_DEPT --> PROD_SEC --> PROD_OP
    end

    subgraph DEPT_PPIC ["4. Departemen PPIC"]
        PPIC_DEPT["<b>Dept Head PPIC</b><br/>Head of PPIC"]
        PPIC_SEC["<b>Section Head PPIC</b><br/>Riky Sutriadi Putra<br/><i>(CFT Step 3)</i>"]
        PPIC_STAFF["<b>Staff PPIC / Material Planner</b><br/>Staff Pengendalian Material & Part<br/><i>(Kesiapan Stok Komponen)</i>"]
        PPIC_DEPT --> PPIC_SEC --> PPIC_STAFF
    end

    subgraph DEPT_QA ["5. Quality Assurance (QA)"]
        QA_DEPT["<b>Dept Head QA</b><br/>Agung Budiyanto"]
        QA_APQP_SEC["<b>Section Head QA / APQP</b><br/>Teguh Nur Tolib<br/><i>(QCPC & Step 4 CFT)</i>"]
        QA_CLAIM_SEC["<b>SPV Quality Claim</b><br/>Maulana Ahve Yunas<br/><i>(Reviewer PICA Step 1)</i>"]
        QA_APQP_STAFF["<b>QC / APQP Engineer</b><br/>Ghradika A., M. Andika<br/><i>(Creator QCPC)</i>"]
        QA_CLAIM_STAFF["<b>Quality Claim PIC</b><br/>Kurniawan S., Juju J.<br/><i>(Creator PICA)</i>"]
        
        QA_DEPT --> QA_APQP_SEC --> QA_APQP_STAFF
        QA_DEPT --> QA_CLAIM_SEC --> QA_CLAIM_STAFF
    end

    DIV --> PE_DEPT
    DIV --> PEME_DEPT
    DIV --> DEPT_PROD
    DIV --> DEPT_PPIC
    DIV --> DEPT_QA
```

---

## 2. 🔄 Diagram Alur Kerja Pengguna Lintas Jabatan (Swimlane Activity Diagram)

Diagram ini memetakan alur estafet pekerjaan antar departemen dan hierarki persetujuan (*swimlane*), mulai dari desain produk, validasi proses CFT, kendali harian lantai produksi, hingga penanganan klaim mutu yang memiliki *closed-loop feedback*.

### A. Kode PlantUML (Activity Diagram dengan Swimlane)
```plantuml
@startuml
skinparam defaultFontName "Helvetica"
skinparam shadowing false
skinparam packageTitleAlignment left

title Alur Kerja Terintegrasi (Cross-Functional Userflow) Berbasis Jabatan\nPT Astra Juoku Indonesia

|#DBEAFE|Product Engineering (PE)|
start
:Design Engineer membuat Draft DFMEA;
:Analisis Risiko Desain & Kegagalan Fungsi Komponen;
:Review Teknis oleh SPV / Section Head PE;
:Pengesahan Dokumen oleh Dept Head PE (Antony);
:Rilis Karakteristik Khusus (Special Characteristics);

|#DCFCE7|Production Engineering (PEME)|
:Process Engineer (Hadiid P.) menarik parameter DFMEA;
:Penyusunan Draft PFMEA (Man, Machine, Method, Material);
:Step 1: Check PEME oleh Dedy Sukma Saputra;

|#F1F5F9|Tim CFT Lintas Departemen|
:Step 2: Review Produksi oleh Jakaria;
:Step 3: Review PPIC oleh Riky Sutriadi Putra;
:Step 4: Review Quality Assurance oleh Teguh Nur Tolib;
:Step 5: Review Product Engineering oleh Ridwan Syarif;

|#DCFCE7|Production Engineering (PEME)|
:Step 6: Final Approval oleh Dept Head PEME (Irfina Febianti);
:Dokumen PFMEA Berstatus Approved;

|#FEF3C7|Quality Assurance (QA / QC)|
:QC/APQP Engineer membuat Draft QCPC;
note right: Otomatis sinkronisasi titik proses\ndan parameter kritis dari PFMEA
:Verifikasi Metode Inspeksi oleh Section Head QA (Teguh N.);
:Pengesahan Lembar Kendali oleh Dept Head;

|#F8FAFC|Lantai Produksi (Shopfloor)|
:Implementasi Kendali Mutu Harian oleh Operator;
if (Ditemukan Cacat Kritis / Klaim Customer?) then (Ya)
    |#FEE2E2|QA Customer Claim (PICA)|
    :Input Insiden Klaim Mutu oleh Claim PIC;
    :Investigasi Akar Masalah (5-Why & Fishbone);
    :Perumusan Tindakan Sementara (ICA) & Permanen (PCA);
    :Step 1 Check: SPV Claim (Maulana A.);
    :Step 2 Review: Sec Head QA (Teguh N.);
    :Step 3 Final Approval: Dept Head QA (Agung B.);
    
    |#DCFCE7|Production Engineering (PEME)|
    -[#red,dashed]->
    :<b>Closed-Loop Trigger:</b>\nMemicu Revisi Dokumen PFMEA & DFMEA;
    note right: Memperbarui nilai Severity,\nOccurrence, atau Detection (Audit Trail)
    stop
else (Tidak)
    :Produksi Berjalan Terkendali (Zero Defect);
    stop
endif

@enduml
```

### B. Kode Mermaid (State / Flowchart Pipeline)
```mermaid
flowchart TD
    subgraph PE ["1. Product Engineering (R&D)"]
        PE1["Staff PE: Draft DFMEA"] --> PE2["SPV PE: Review Teknis"]
        PE2 --> PE3["Dept Head PE (Antony): Final Approval"]
        PE3 --> PE4["Rilis Karakteristik Khusus"]
    end

    subgraph PEME ["2. Production Engineering & CFT"]
        PE4 --> PF1["Process Eng (Hadiid P): Draft PFMEA"]
        PF1 --> CFT1["Step 1: Check PEME (Dedy S)"]
        CFT1 --> CFT2["Step 2: Produksi (Jakaria)"]
        CFT2 --> CFT3["Step 3: PPIC (Riky S)"]
        CFT3 --> CFT4["Step 4: QA (Teguh N)"]
        CFT4 --> CFT5["Step 5: PE (Ridwan S)"]
        CFT5 --> CFT6["Step 6: Dept Head PEME (Irfina F)"]
        CFT6 --> PF_APP["PFMEA Status: APPROVED"]
    end

    subgraph QC ["3. QA / QC APQP"]
        PF_APP --> QC1["QC Eng: Auto-sync Draft QCPC"]
        QC1 --> QC2["Sec Head QA (Teguh N): Verifikasi Inspeksi"]
        QC2 --> QC3["Dept Head: Pengesahan QCPC"]
        QC3 --> SHOP["Pelaksanaan Inspeksi di Lantai Produksi"]
    end

    subgraph PICA ["4. QA Customer Claim (PICA)"]
        SHOP -- Ada Klaim Mutu / Cacat --o PICA1["Claim PIC: Input Kasus & 5-Why"]
        PICA1 --> PICA2["SPV Claim (Maulana A): Check Tindakan"]
        PICA2 --> PICA3["Sec Head QA (Teguh N): Verifikasi Efektivitas"]
        PICA3 --> PICA4["Dept Head QA (Agung B): Close Case"]
    end

    PICA4 -.->|🔄 Closed-Loop Feedback: Trigger Revisi Risiko| PF1
    PICA4 -.->|🔄 Trigger Perubahan Desain| PE1
```

---

## 3. ⏱️ Sequence Diagram: Alur Approval Berjenjang 6-Step CFT

Diagram interaksi sekuensial yang menggambarkan protokol pertukaran pesan, validasi bertingkat, dan pencatatan riwayat audit (*audit trail*) pada database.

### A. Kode PlantUML (Sequence Diagram)
```plantuml
@startuml
autonumber
skinparam defaultFontName "Helvetica"
skinparam BoxPadding 10
skinparam ParticipantPadding 10

title Sequence Diagram: Alur Persetujuan Bertingkat CFT (PFMEA Module)\nPT Astra Juoku Indonesia

actor "Process Engineer\n(Hadiid P. - Creator)" as Creator #DCFCE7
boundary "Web Portal\nPFMEA" as Web #FFFFFF
control "Approval Workflow\nEngine" as Engine #DBEAFE
actor "Step 1: PEME\n(Dedy S.)" as Step1 #E0E7FF
actor "Step 2: Produksi\n(Jakaria)" as Step2 #F1F5F9
actor "Step 3: PPIC\n(Riky S.)" as Step3 #F1F5F9
actor "Step 4: QA\n(Teguh N.)" as Step4 #FEF3C7
actor "Step 5: PE\n(Ridwan S.)" as Step5 #EEF2FF
actor "Step 6: Dept Head PEME\n(Irfina F. - Final)" as Step6 #DCFCE7
database "Database\nMySQL (Audit Trail)" as DB #CBD5E1

Creator -> Web: Submit Dokumen PFMEA (Draft)
Web -> Engine: Inisialisasi Alur Persetujuan 6-Step CFT
Engine -> DB: Set status = "submitted", current_step = 1
Engine --> Step1: Kirim Notifikasi Review Step 1 (PEME)

Step1 -> Web: Review Teknis & Verifikasi Proses
Step1 -> Web: Klik Approve (Lolos Verifikasi)
Web -> Engine: Process Approval Step 1
Engine -> DB: Catat Log Riwayat Revisi (Audit Trail Step 1)
Engine --> Step2: Notifikasi Review Step 2 (Produksi)

Step2 -> Web: Validasi Kemudahan Kerja Lini
Step2 -> Web: Klik Approve Step 2
Web -> Engine: Process Approval Step 2
Engine -> DB: Catat Log Riwayat Revisi Step 2
Engine --> Step3: Notifikasi Review Step 3 (PPIC)

Step3 -> Web: Validasi Ketersediaan Material
Step3 -> Web: Klik Approve Step 3
Web -> Engine: Process Approval Step 3
Engine -> DB: Catat Log Riwayat Revisi Step 3
Engine --> Step4: Notifikasi Review Step 4 (QA)

Step4 -> Web: Validasi Standar Kualitas & Deteksi Cacat
Step4 -> Web: Klik Approve Step 4
Web -> Engine: Process Approval Step 4
Engine -> DB: Catat Log Riwayat Revisi Step 4
Engine --> Step5: Notifikasi Review Step 5 (PE)

Step5 -> Web: Konfirmasi Batasan Desain Komponen
Step5 -> Web: Klik Approve Step 5
Web -> Engine: Process Approval Step 5
Engine -> DB: Catat Log Riwayat Revisi Step 5
Engine --> Step6: Notifikasi Final Approval (Dept Head)

Step6 -> Web: Review Ringkasan Analisis Risiko (Action Priority)
Step6 -> Web: Klik Final Approve
Web -> Engine: Selesaikan Siklus Approval
Engine -> DB: Set status = "approved", final_approval_at = NOW()
Engine -> Creator: Notifikasi: Dokumen Resmi Dirilis
Engine -> Web: Buka Akses Auto-Pipeline ke Modul QCPC
@enduml
```

### B. Kode Mermaid (Sequence Diagram)
```mermaid
sequenceDiagram
    autonumber
    actor Creator as Process Engineer (Hadiid P.)
    participant Web as Web Sub-Portal PFMEA
    participant Engine as Workflow Engine
    actor S1 as Step 1: PEME (Dedy S.)
    actor S2 as Step 2: Produksi (Jakaria)
    actor S3 as Step 3: PPIC (Riky S.)
    actor S4 as Step 4: QA (Teguh N.)
    actor S5 as Step 5: PE (Ridwan S.)
    actor S6 as Step 6: Dept Head PEME (Irfina F.)
    participant DB as Database (Audit Trail)

    Creator->>Web: Submit Dokumen PFMEA (Draft)
    Web->>Engine: Inisialisasi Alur Persetujuan 6-Step CFT
    Engine->>DB: Set status = 'submitted', current_step = 1
    Engine-->>S1: Kirim Notifikasi Review Step 1

    S1->>Web: Review & Klik Approve Step 1
    Web->>Engine: Catat Log Approval PEME
    Engine->>DB: Simpan Audit Trail Step 1
    Engine-->>S2: Notifikasi Step 2 (Produksi)

    S2->>Web: Validasi Lini & Klik Approve Step 2
    Web->>Engine: Catat Log Approval Produksi
    Engine->>DB: Simpan Audit Trail Step 2
    Engine-->>S3: Notifikasi Step 3 (PPIC)

    S3->>Web: Validasi Material & Klik Approve Step 3
    Web->>Engine: Catat Log Approval PPIC
    Engine->>DB: Simpan Audit Trail Step 3
    Engine-->>S4: Notifikasi Step 4 (QA)

    S4->>Web: Validasi Standar Mutu & Klik Approve Step 4
    Web->>Engine: Catat Log Approval QA
    Engine->>DB: Simpan Audit Trail Step 4
    Engine-->>S5: Notifikasi Step 5 (PE)

    S5->>Web: Konfirmasi Desain & Klik Approve Step 5
    Web->>Engine: Catat Log Approval PE
    Engine->>DB: Simpan Audit Trail Step 5
    Engine-->>S6: Notifikasi Final Approval Step 6

    S6->>Web: Review Ringkasan Risiko & Final Approve
    Web->>Engine: Selesaikan Siklus Approval
    Engine->>DB: Set status = 'approved', generated_at = NOW()
    Engine-->>Creator: Notifikasi: Dokumen Resmi Dirilis
    Engine-->>Web: Buka Akses Auto-Pipeline ke Modul QCPC
```

---

## 4. 💡 Panduan Cepat Salin ke Web UML

1. **PlantText ([planttext.com](https://www.planttext.com/)):**
   * Buka browser dan kunjungi `planttext.com`.
   * Hapus contoh teks default di editor sebelah kiri.
   * Salin blok kode **PlantUML** di atas (mulai dari `@startuml` sampai `@enduml`).
   * Tempelkan (*paste*) ke editor dan klik tombol **Refresh / Render**.
   * Diagram dapat diunduh sebagai gambar PNG atau SVG.

2. **Mermaid Live Editor ([mermaid.live](https://mermaid.live/)):**
   * Buka browser dan kunjungi `mermaid.live`.
   * Salin blok kode **Mermaid** di atas.
   * Tempelkan (*paste*) ke panel kode sebelah kiri.
   * Diagram akan otomatis dirender di sebelah kanan secara instan.

3. **draw.io ([app.diagrams.net](https://app.diagrams.net/)):**
   * Buka lembar kerja baru di draw.io.
   * Klik menu atas: **Arrange** ➔ **Insert** ➔ **Advanced** ➔ Pilih **PlantUML** atau **Mermaid**.
   * Tempelkan kode dan klik **Insert**. Diagram akan langsung terbentuk menjadi objek shape yang bisa diedit warnanya.
