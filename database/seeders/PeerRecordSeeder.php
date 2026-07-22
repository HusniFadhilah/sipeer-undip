<?php

namespace Database\Seeders;

use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\User;
use Illuminate\Database\Seeder;

class PeerRecordSeeder extends Seeder
{
    /**
     * Informal subject labels used in the demo dataset below, mapped to the
     * official SpecificSubject name seeded by SpecificSubjectSeeder. Names not
     * listed here (or with no match for the record's peer_type) fall back to
     * the "Other" free-text path so the FK never points at the wrong subject.
     */
    private const SPECIFIC_SUBJECT_MAP = [
        'Civil Engineering' => 'Engineering - Civil & Structural',
        'Electrical & Electronic Engineering' => 'Engineering - Electrical & Electronic',
        'Computer Science & IT' => 'Computer Science',
        'Mechanical Engineering' => 'Engineering - Mechanical & Manufacturing',
        'Environmental Engineering' => 'Engineering - Other',
        'Chemical Engineering' => 'Engineering - Chemical',
        'Software Engineering' => 'Computer Science',
        'Industrial Engineering' => 'Engineering - Mechanical & Manufacturing',
        'Materials Science' => 'Materials Science',
        'Chemistry' => 'Chemistry',
        'Marine Sciences' => 'Marine Sciences',
        'Environmental Sciences' => 'Environmental Sciences',
        'Mathematics' => 'Mathematics',
        'Physics' => 'Physics',
        'Meteorology' => 'Earth Sciences',
        'Law' => 'Law',
        'Political Science' => 'Politics & International Studies',
        'International Relations' => 'Politics & International Studies',
        'Economics' => 'Economics & Econometrics',
        'Business Administration' => 'Business & Management Studies',
        'Management' => 'Business & Management Studies',
        'Sociology' => 'Sociology',
        'Education' => 'Education',
        'Public Administration' => 'Social Policy & Administration',
        'Communication Studies' => 'Communication & Media Studies',
        'Accounting & Finance' => 'Accounting & Finance',
        'Psychology' => 'Psychology',
        'Biochemistry' => 'Biological Sciences',
        'Genetics' => 'Biological Sciences',
        'Biology' => 'Biological Sciences',
        'Pharmacology' => 'Pharmacology',
        'Agriculture & Food Sciences' => 'Agriculture & Forestry',
        'History' => 'History',
        'Philosophy' => 'Philosophy',
        'Religious Studies' => 'Theology; Divinity & Religious Studies',
        'Languages & Literature' => 'English Language & Literature',
        'Archaeology' => 'Archaeology',
    ];

    public function run(): void
    {
        $faculties = Faculty::all()->keyBy('code');
        $adminUser = User::where('role', 'admin')->first();

        // Type-aware lookups: BroadSubject/SpecificSubject names are duplicated
        // per peer_type (academic vs employer), so a plain name-only keyBy()
        // would silently collide and resolve to the wrong type's row.
        $specificByType = SpecificSubject::with('broadSubject')->get()
            ->groupBy(fn($s) => $s->broadSubject->type)
            ->map(fn($group) => $group->keyBy('name'));

        // Resolves a (peerType, broad label, specific label) triple to real
        // subject IDs. Falls back to the "Other" free-text columns whenever
        // the informal label has no confident official match, rather than
        // guessing and creating a wrong/mismatched-type link.
        $resolveSubject = function (string $peerType, string $broadLabel, string $specificLabel) use ($specificByType) {
            $officialName = self::SPECIFIC_SUBJECT_MAP[$specificLabel] ?? null;
            $specific = $officialName ? ($specificByType[$peerType][$officialName] ?? null) : null;

            if ($specific) {
                return [$specific->broad_subject_id, $specific->id, null, null];
            }

            return [null, null, $broadLabel, $specificLabel];
        };

        // -----------------------------------------------------------------------
        // ACADEMIC PEER DATA
        // -----------------------------------------------------------------------
        $academic = [
            // Engineering & Technology
            ['title'=>'Prof.','first_name'=>'James','last_name'=>'Anderson','job_title'=>'Professor of Civil Engineering','department'=>'Civil Engineering','institution'=>'Massachusetts Institute of Technology','country'=>'United States','territory'=>'Massachusetts','email'=>'j.anderson@mit.edu','broad'=>'Engineering & Technology','specific'=>'Civil Engineering','faculty'=>'FT','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Yuki','last_name'=>'Tanaka','job_title'=>'Associate Professor','department'=>'Electrical Engineering','institution'=>'University of Tokyo','country'=>'Japan','territory'=>'Tokyo','email'=>'y.tanaka@u-tokyo.ac.jp','broad'=>'Engineering & Technology','specific'=>'Electrical & Electronic Engineering','faculty'=>'FT','year'=>2025,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Rajesh','last_name'=>'Kumar','job_title'=>'Professor of Computer Science','department'=>'Computer Science','institution'=>'Indian Institute of Technology Delhi','country'=>'India','territory'=>'Delhi','email'=>'r.kumar@iitd.ac.in','broad'=>'Engineering & Technology','specific'=>'Computer Science & IT','faculty'=>'FT','year'=>2025,'status'=>'locked'],
            ['title'=>'Dr.','first_name'=>'Maria','last_name'=>'Schmidt','job_title'=>'Senior Researcher','department'=>'Mechanical Engineering','institution'=>'RWTH Aachen University','country'=>'Germany','territory'=>'Aachen','email'=>'m.schmidt@rwth-aachen.de','broad'=>'Engineering & Technology','specific'=>'Mechanical Engineering','faculty'=>'FT','year'=>2026,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Chen','last_name'=>'Wei','job_title'=>'Chair Professor','department'=>'Environmental Engineering','institution'=>'Tsinghua University','country'=>'China','territory'=>'Beijing','email'=>'chen.wei@tsinghua.edu.cn','broad'=>'Engineering & Technology','specific'=>'Environmental Engineering','faculty'=>'FT','year'=>2026,'status'=>'draft'],
            ['title'=>'Dr.','first_name'=>'Ahmad','last_name'=>'Hassan','job_title'=>'Associate Professor','department'=>'Chemical Engineering','institution'=>'University of Malaya','country'=>'Malaysia','territory'=>'Kuala Lumpur','email'=>'ahmad.hassan@um.edu.my','broad'=>'Engineering & Technology','specific'=>'Chemical Engineering','faculty'=>'FT','year'=>2026,'status'=>'validated'],

            // Life Sciences & Medicine
            ['title'=>'Prof.','first_name'=>'Sarah','last_name'=>'Williams','job_title'=>'Professor of Medicine','department'=>'Internal Medicine','institution'=>'Harvard Medical School','country'=>'United States','territory'=>'Massachusetts','email'=>'s.williams@hms.harvard.edu','broad'=>'Life Sciences & Medicine','specific'=>'Medicine & Surgery','faculty'=>'FK','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Hiroshi','last_name'=>'Yamamoto','job_title'=>'Senior Consultant Surgeon','department'=>'Surgery','institution'=>'Osaka University Hospital','country'=>'Japan','territory'=>'Osaka','email'=>'h.yamamoto@hosp.med.osaka-u.ac.jp','broad'=>'Life Sciences & Medicine','specific'=>'Medicine & Surgery','faculty'=>'FK','year'=>2025,'status'=>'locked'],
            ['title'=>'Prof.','first_name'=>'Emma','last_name'=>'Thompson','job_title'=>'Professor of Public Health','department'=>'Epidemiology','institution'=>'London School of Hygiene & Tropical Medicine','country'=>'United Kingdom','territory'=>'London','email'=>'e.thompson@lshtm.ac.uk','broad'=>'Life Sciences & Medicine','specific'=>'Public Health','faculty'=>'FKM','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Muhammad','last_name'=>'Rizal','job_title'=>'Lecturer','department'=>'Pharmacology','institution'=>'Universiti Kebangsaan Malaysia','country'=>'Malaysia','territory'=>'Bangi','email'=>'m.rizal@ukm.edu.my','broad'=>'Life Sciences & Medicine','specific'=>'Pharmacology','faculty'=>'FK','year'=>2026,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Anna','last_name'=>'Kowalski','job_title'=>'Full Professor','department'=>'Biochemistry','institution'=>'University of Warsaw','country'=>'Poland','territory'=>'Warsaw','email'=>'a.kowalski@uw.edu.pl','broad'=>'Life Sciences & Medicine','specific'=>'Biochemistry','faculty'=>'FSM','year'=>2026,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'David','last_name'=>'Lee','job_title'=>'Assistant Professor','department'=>'Genetics','institution'=>'National University of Singapore','country'=>'Singapore','territory'=>'Singapore','email'=>'d.lee@nus.edu.sg','broad'=>'Life Sciences & Medicine','specific'=>'Genetics','faculty'=>'FK','year'=>2026,'status'=>'draft'],

            // Natural Sciences
            ['title'=>'Prof.','first_name'=>'Robert','last_name'=>'Morrison','job_title'=>'Professor of Chemistry','department'=>'Chemistry','institution'=>'University of Cambridge','country'=>'United Kingdom','territory'=>'Cambridge','email'=>'r.morrison@chem.cam.ac.uk','broad'=>'Natural Sciences','specific'=>'Chemistry','faculty'=>'FSM','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Li','last_name'=>'Qiang','job_title'=>'Research Scientist','department'=>'Marine Sciences','institution'=>'National Taiwan Ocean University','country'=>'Taiwan','territory'=>'Keelung','email'=>'li.qiang@ntou.edu.tw','broad'=>'Natural Sciences','specific'=>'Marine Sciences','faculty'=>'FPIK','year'=>2025,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Johan','last_name'=>'van der Berg','job_title'=>'Chair Professor','department'=>'Environmental Sciences','institution'=>'Wageningen University','country'=>'Netherlands','territory'=>'Wageningen','email'=>'j.vandenberg@wur.nl','broad'=>'Natural Sciences','specific'=>'Environmental Sciences','faculty'=>'FSM','year'=>2025,'status'=>'locked'],
            ['title'=>'Dr.','first_name'=>'Siti','last_name'=>'Aminah','job_title'=>'Senior Lecturer','department'=>'Mathematics','institution'=>'Universiti Sains Malaysia','country'=>'Malaysia','territory'=>'Penang','email'=>'siti.aminah@usm.my','broad'=>'Natural Sciences','specific'=>'Mathematics','faculty'=>'FSM','year'=>2026,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Peter','last_name'=>'Nielsen','job_title'=>'Professor','department'=>'Physics','institution'=>'Technical University of Denmark','country'=>'Denmark','territory'=>'Lyngby','email'=>'p.nielsen@dtu.dk','broad'=>'Natural Sciences','specific'=>'Physics','faculty'=>'FSM','year'=>2026,'status'=>'validated'],

            // Social Sciences & Management
            ['title'=>'Prof.','first_name'=>'Michael','last_name'=>'Brown','job_title'=>'Professor of Law','department'=>'International Law','institution'=>'University of Oxford','country'=>'United Kingdom','territory'=>'Oxford','email'=>'m.brown@law.ox.ac.uk','broad'=>'Social Sciences & Management','specific'=>'Law','faculty'=>'FH','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Nur','last_name'=>'Hidayah','job_title'=>'Associate Professor','department'=>'Political Science','institution'=>'Universiti Malaya','country'=>'Malaysia','territory'=>'Kuala Lumpur','email'=>'nur.hidayah@um.edu.my','broad'=>'Social Sciences & Management','specific'=>'Political Science','faculty'=>'FISIP','year'=>2025,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Jean','last_name'=>'Dupont','job_title'=>'Professor of Economics','department'=>'Economics','institution'=>'Sciences Po Paris','country'=>'France','territory'=>'Paris','email'=>'j.dupont@sciencespo.fr','broad'=>'Social Sciences & Management','specific'=>'Economics','faculty'=>'FEB','year'=>2025,'status'=>'locked'],
            ['title'=>'Dr.','first_name'=>'Kenji','last_name'=>'Suzuki','job_title'=>'Professor','department'=>'Business Administration','institution'=>'Hitotsubashi University','country'=>'Japan','territory'=>'Tokyo','email'=>'k.suzuki@hit-u.ac.jp','broad'=>'Social Sciences & Management','specific'=>'Business Administration','faculty'=>'FEB','year'=>2026,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Lisa','last_name'=>'Morgan','job_title'=>'Full Professor','department'=>'Psychology','institution'=>'University of Melbourne','country'=>'Australia','territory'=>'Victoria','email'=>'l.morgan@unimelb.edu.au','broad'=>'Social Sciences & Management','specific'=>'Psychology','faculty'=>'FPSI','year'=>2026,'status'=>'submitted'],
            ['title'=>'Dr.','first_name'=>'Carlos','last_name'=>'Santos','job_title'=>'Associate Professor','department'=>'Sociology','institution'=>'University of Sao Paulo','country'=>'Brazil','territory'=>'Sao Paulo','email'=>'c.santos@usp.br','broad'=>'Social Sciences & Management','specific'=>'Sociology','faculty'=>'FISIP','year'=>2026,'status'=>'validated'],

            // Arts & Humanities
            ['title'=>'Prof.','first_name'=>'Nguyen','last_name'=>'Thanh','job_title'=>'Professor of Literature','department'=>'Asian Literature','institution'=>'Hanoi University','country'=>'Vietnam','territory'=>'Hanoi','email'=>'nguyen.thanh@hanu.edu.vn','broad'=>'Arts & Humanities','specific'=>'Languages & Literature','faculty'=>'FIB','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Sophie','last_name'=>'Laurent','job_title'=>'Senior Lecturer','department'=>'History','institution'=>'Sorbonne University','country'=>'France','territory'=>'Paris','email'=>'s.laurent@sorbonne-universite.fr','broad'=>'Arts & Humanities','specific'=>'History','faculty'=>'FIB','year'=>2025,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Amir','last_name'=>'Al-Rashid','job_title'=>'Professor of Philosophy','department'=>'Philosophy','institution'=>'American University of Beirut','country'=>'Lebanon','territory'=>'Beirut','email'=>'a.alrashid@aub.edu.lb','broad'=>'Arts & Humanities','specific'=>'Philosophy','faculty'=>'FIB','year'=>2026,'status'=>'validated'],

            // FPP, FPIK, SPS, SV
            ['title'=>'Prof.','first_name'=>'Nguyen','last_name'=>'Van Hoa','job_title'=>'Professor of Aquaculture','department'=>'Fisheries','institution'=>'Can Tho University','country'=>'Vietnam','territory'=>'Can Tho','email'=>'nvhoa@ctu.edu.vn','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPIK','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Thomas','last_name'=>'Mueller','job_title'=>'Senior Researcher','department'=>'Animal Science','institution'=>'University of Hohenheim','country'=>'Germany','territory'=>'Stuttgart','email'=>'t.mueller@uni-hohenheim.de','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPP','year'=>2025,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Wang','last_name'=>'Fang','job_title'=>'Distinguished Professor','department'=>'Graduate School','institution'=>'Zhejiang University','country'=>'China','territory'=>'Hangzhou','email'=>'wang.fang@zju.edu.cn','broad'=>'Natural Sciences','specific'=>'Statistics','faculty'=>'SPS','year'=>2025,'status'=>'locked'],
            ['title'=>'Dr.','first_name'=>'Nurul','last_name'=>'Ain','job_title'=>'Lecturer','department'=>'Vocational Education','institution'=>'Universiti Tun Hussein Onn Malaysia','country'=>'Malaysia','territory'=>'Johor','email'=>'nurul.ain@uthm.edu.my','broad'=>'Social Sciences & Management','specific'=>'Education','faculty'=>'SV','year'=>2026,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Mark','last_name'=>'Johnson','job_title'=>'Professor of Regional Studies','department'=>'Regional Development','institution'=>'University of Queensland','country'=>'Australia','territory'=>'Queensland','email'=>'m.johnson@uq.edu.au','broad'=>'Social Sciences & Management','specific'=>'Public Administration','faculty'=>'SPS','year'=>2026,'status'=>'validated'],

            // Indonesian university partners and Undip-related networks
            ['title'=>'Prof.','first_name'=>'Bambang','last_name'=>'Suharto','job_title'=>'Professor of Public Law','department'=>'Faculty of Law','institution'=>'Universitas Indonesia','country'=>'Indonesia','territory'=>'Depok','email'=>'bambang.suharto@ui.ac.id','broad'=>'Social Sciences & Management','specific'=>'Law','faculty'=>'FH','year'=>2023,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Retno','last_name'=>'Wulandari','job_title'=>'Senior Lecturer','department'=>'Department of Management','institution'=>'Universitas Gadjah Mada','country'=>'Indonesia','territory'=>'Yogyakarta','email'=>'retno.wulandari@ugm.ac.id','broad'=>'Social Sciences & Management','specific'=>'Management','faculty'=>'FEB','year'=>2023,'status'=>'locked'],
            ['title'=>'Prof.','first_name'=>'Arif','last_name'=>'Nugroho','job_title'=>'Professor of Coastal Engineering','department'=>'Civil Engineering','institution'=>'Institut Teknologi Bandung','country'=>'Indonesia','territory'=>'Bandung','email'=>'arif.nugroho@itb.ac.id','broad'=>'Engineering & Technology','specific'=>'Civil Engineering','faculty'=>'FT','year'=>2023,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Maya','last_name'=>'Kartika','job_title'=>'Consultant Cardiologist','department'=>'Cardiology','institution'=>'Universitas Airlangga','country'=>'Indonesia','territory'=>'Surabaya','email'=>'maya.kartika@fk.unair.ac.id','broad'=>'Life Sciences & Medicine','specific'=>'Medicine & Surgery','faculty'=>'FK','year'=>2023,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Slamet','last_name'=>'Widodo','job_title'=>'Professor of Animal Nutrition','department'=>'Animal Science','institution'=>'IPB University','country'=>'Indonesia','territory'=>'Bogor','email'=>'slamet.widodo@apps.ipb.ac.id','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPP','year'=>2023,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Nadia','last_name'=>'Puspitasari','job_title'=>'Lecturer in Indonesian Literature','department'=>'Indonesian Literature','institution'=>'Universitas Sebelas Maret','country'=>'Indonesia','territory'=>'Surakarta','email'=>'nadia.puspitasari@staff.uns.ac.id','broad'=>'Arts & Humanities','specific'=>'Languages & Literature','faculty'=>'FIB','year'=>2023,'status'=>'need_revision'],
            ['title'=>'Prof.','first_name'=>'Fajar','last_name'=>'Hidayat','job_title'=>'Professor of Public Policy','department'=>'Public Administration','institution'=>'Universitas Padjadjaran','country'=>'Indonesia','territory'=>'Bandung','email'=>'fajar.hidayat@unpad.ac.id','broad'=>'Social Sciences & Management','specific'=>'Public Administration','faculty'=>'FISIP','year'=>2023,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Lestari','last_name'=>'Handayani','job_title'=>'Associate Professor','department'=>'Statistics','institution'=>'Institut Teknologi Sepuluh Nopember','country'=>'Indonesia','territory'=>'Surabaya','email'=>'lestari.handayani@its.ac.id','broad'=>'Natural Sciences','specific'=>'Statistics','faculty'=>'FSM','year'=>2023,'status'=>'locked'],
            ['title'=>'Dr.','first_name'=>'Raden','last_name'=>'Kusumo','job_title'=>'Public Health Researcher','department'=>'Epidemiology','institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'raden.kusumo@live.undip.ac.id','broad'=>'Life Sciences & Medicine','specific'=>'Public Health','faculty'=>'FKM','year'=>2023,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Intan','last_name'=>'Pramudita','job_title'=>'Professor of Fisheries Resource Management','department'=>'Aquatic Resources','institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'intan.pramudita@fpik.undip.ac.id','broad'=>'Natural Sciences','specific'=>'Marine Sciences','faculty'=>'FPIK','year'=>2023,'status'=>'submitted'],
            ['title'=>'Dr.','first_name'=>'Bagus','last_name'=>'Prakoso','job_title'=>'Clinical Psychologist and Lecturer','department'=>'Psychology','institution'=>'Universitas Gadjah Mada','country'=>'Indonesia','territory'=>'Yogyakarta','email'=>'bagus.prakoso@ugm.ac.id','broad'=>'Social Sciences & Management','specific'=>'Psychology','faculty'=>'FPSI','year'=>2023,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Ratih','last_name'=>'Cahyani','job_title'=>'Professor of Environmental Governance','department'=>'Graduate School','institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'ratih.cahyani@sps.undip.ac.id','broad'=>'Natural Sciences','specific'=>'Environmental Sciences','faculty'=>'SPS','year'=>2023,'status'=>'draft'],
            ['title'=>'Dr.','first_name'=>'Teguh','last_name'=>'Saputra','job_title'=>'Lecturer of Applied Engineering','department'=>'Industrial Technology','institution'=>'Politeknik Negeri Semarang','country'=>'Indonesia','territory'=>'Semarang','email'=>'teguh.saputra@polines.ac.id','broad'=>'Engineering & Technology','specific'=>'Industrial Engineering','faculty'=>'SV','year'=>2023,'status'=>'validated'],

            ['title'=>'Prof.','first_name'=>'Sri','last_name'=>'Utami','job_title'=>'Professor of Criminal Law','department'=>'Faculty of Law','institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'sri.utami@fh.undip.ac.id','broad'=>'Social Sciences & Management','specific'=>'Law','faculty'=>'FH','year'=>2024,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Aditya','last_name'=>'Mahendra','job_title'=>'Associate Professor of Economics','department'=>'Economics','institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'aditya.mahendra@feb.undip.ac.id','broad'=>'Social Sciences & Management','specific'=>'Economics','faculty'=>'FEB','year'=>2024,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Dwi','last_name'=>'Cahyono','job_title'=>'Professor of Chemical Engineering','department'=>'Chemical Engineering','institution'=>'Institut Teknologi Sepuluh Nopember','country'=>'Indonesia','territory'=>'Surabaya','email'=>'dwi.cahyono@chem-eng.its.ac.id','broad'=>'Engineering & Technology','specific'=>'Chemical Engineering','faculty'=>'FT','year'=>2024,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Rina','last_name'=>'Maharani','job_title'=>'Lecturer in Tropical Medicine','department'=>'Parasitology','institution'=>'Universitas Indonesia','country'=>'Indonesia','territory'=>'Jakarta','email'=>'rina.maharani@ui.ac.id','broad'=>'Life Sciences & Medicine','specific'=>'Medicine & Surgery','faculty'=>'FK','year'=>2024,'status'=>'locked'],
            ['title'=>'Prof.','first_name'=>'Hadi','last_name'=>'Pramono','job_title'=>'Professor of Crop Science','department'=>'Agroecotechnology','institution'=>'Universitas Brawijaya','country'=>'Indonesia','territory'=>'Malang','email'=>'hadi.pramono@ub.ac.id','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPP','year'=>2024,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Ayu','last_name'=>'Permatasari','job_title'=>'Lecturer in History','department'=>'History','institution'=>'Universitas Negeri Semarang','country'=>'Indonesia','territory'=>'Semarang','email'=>'ayu.permatasari@mail.unnes.ac.id','broad'=>'Arts & Humanities','specific'=>'History','faculty'=>'FIB','year'=>2024,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Yusuf','last_name'=>'Maulana','job_title'=>'Professor of International Relations','department'=>'International Relations','institution'=>'Universitas Gadjah Mada','country'=>'Indonesia','territory'=>'Yogyakarta','email'=>'yusuf.maulana@ugm.ac.id','broad'=>'Social Sciences & Management','specific'=>'International Relations','faculty'=>'FISIP','year'=>2024,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Sekar','last_name'=>'Ningrum','job_title'=>'Researcher in Applied Chemistry','department'=>'Chemistry','institution'=>'Badan Riset dan Inovasi Nasional','country'=>'Indonesia','territory'=>'Bandung','email'=>'sekar.ningrum@brin.go.id','broad'=>'Natural Sciences','specific'=>'Chemistry','faculty'=>'FSM','year'=>2024,'status'=>'need_revision'],
            ['title'=>'Prof.','first_name'=>'Eko','last_name'=>'Susanto','job_title'=>'Professor of Occupational Health','department'=>'Public Health','institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'eko.susanto@fkm.undip.ac.id','broad'=>'Life Sciences & Medicine','specific'=>'Public Health','faculty'=>'FKM','year'=>2024,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Mega','last_name'=>'Pertiwi','job_title'=>'Marine Biodiversity Lecturer','department'=>'Marine Science','institution'=>'Universitas Hasanuddin','country'=>'Indonesia','territory'=>'Makassar','email'=>'mega.pertiwi@unhas.ac.id','broad'=>'Natural Sciences','specific'=>'Marine Sciences','faculty'=>'FPIK','year'=>2024,'status'=>'locked'],
            ['title'=>'Dr.','first_name'=>'Gilang','last_name'=>'Ramadhan','job_title'=>'Lecturer of Organizational Psychology','department'=>'Psychology','institution'=>'Universitas Padjadjaran','country'=>'Indonesia','territory'=>'Bandung','email'=>'gilang.ramadhan@unpad.ac.id','broad'=>'Social Sciences & Management','specific'=>'Psychology','faculty'=>'FPSI','year'=>2024,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Kartini','last_name'=>'Siregar','job_title'=>'Professor of Development Studies','department'=>'Graduate School','institution'=>'Universitas Indonesia','country'=>'Indonesia','territory'=>'Jakarta','email'=>'kartini.siregar@ui.ac.id','broad'=>'Social Sciences & Management','specific'=>'Public Administration','faculty'=>'SPS','year'=>2024,'status'=>'submitted'],
            ['title'=>'Dr.','first_name'=>'Wahyu','last_name'=>'Kurniawan','job_title'=>'Lecturer of Applied Business','department'=>'Business Administration','institution'=>'Sekolah Vokasi Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'wahyu.kurniawan@vokasi.undip.ac.id','broad'=>'Social Sciences & Management','specific'=>'Business Administration','faculty'=>'SV','year'=>2024,'status'=>'validated'],

            ['title'=>'Dr.','first_name'=>'Putu','last_name'=>'Wirawan','job_title'=>'Associate Professor of Data Science','department'=>'Informatics','institution'=>'Universitas Udayana','country'=>'Indonesia','territory'=>'Denpasar','email'=>'putu.wirawan@unud.ac.id','broad'=>'Engineering & Technology','specific'=>'Computer Science & IT','faculty'=>'FT','year'=>2025,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Dian','last_name'=>'Prawitasari','job_title'=>'Professor of Communication Studies','department'=>'Communication Science','institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'dian.prawitasari@fisip.undip.ac.id','broad'=>'Social Sciences & Management','specific'=>'Communication Studies','faculty'=>'FISIP','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Anindya','last_name'=>'Saraswati','job_title'=>'Lecturer in Bioinformatics','department'=>'Biology','institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'anindya.saraswati@fsm.undip.ac.id','broad'=>'Life Sciences & Medicine','specific'=>'Biology','faculty'=>'FSM','year'=>2026,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Mochamad','last_name'=>'Farhan','job_title'=>'Professor of Halal Product Studies','department'=>'Graduate School','institution'=>'UIN Walisongo Semarang','country'=>'Indonesia','territory'=>'Semarang','email'=>'m.farhan@walisongo.ac.id','broad'=>'Arts & Humanities','specific'=>'Religious Studies','faculty'=>'SPS','year'=>2026,'status'=>'validated'],
        ];

        // -----------------------------------------------------------------------
        // EMPLOYER PEER DATA
        // -----------------------------------------------------------------------
        $employer = [
            // Engineering
            ['title'=>'Ir.','first_name'=>'Budi','last_name'=>'Santoso','job_title'=>'Chief Technology Officer','department'=>'Engineering Division','institution'=>'PT Pertamina (Persero)','country'=>'Indonesia','territory'=>'Jakarta','email'=>'budi.santoso@pertamina.com','broad'=>'Engineering & Technology','specific'=>'Chemical Engineering','faculty'=>'FT','year'=>2025,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Robert','last_name'=>'Jenkins','job_title'=>'Senior Project Manager','department'=>'Infrastructure','institution'=>'Shell International','country'=>'Netherlands','territory'=>'The Hague','email'=>'r.jenkins@shell.com','broad'=>'Engineering & Technology','specific'=>'Environmental Engineering','faculty'=>'FT','year'=>2025,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Priya','last_name'=>'Nair','job_title'=>'Head of R&D','department'=>'Research & Development','institution'=>'Infosys Limited','country'=>'India','territory'=>'Bangalore','email'=>'p.nair@infosys.com','broad'=>'Engineering & Technology','specific'=>'Software Engineering','faculty'=>'FT','year'=>2025,'status'=>'locked'],
            ['title'=>'Mr.','first_name'=>'Hendra','last_name'=>'Wijaya','job_title'=>'Director of Operations','department'=>'Operations','institution'=>'PT PLN (Persero)','country'=>'Indonesia','territory'=>'Jakarta','email'=>'hendra.wijaya@pln.co.id','broad'=>'Engineering & Technology','specific'=>'Electrical & Electronic Engineering','faculty'=>'FT','year'=>2026,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Kevin','last_name'=>'Park','job_title'=>'Vice President Engineering','department'=>'Product Engineering','institution'=>'Samsung Electronics','country'=>'South Korea','territory'=>'Suwon','email'=>'k.park@samsung.com','broad'=>'Engineering & Technology','specific'=>'Electrical & Electronic Engineering','faculty'=>'FT','year'=>2026,'status'=>'submitted'],
            ['title'=>'Ms.','first_name'=>'Fatima','last_name'=>'Al-Zahra','job_title'=>'Senior Engineer','department'=>'Civil Infrastructure','institution'=>'Aramco','country'=>'Saudi Arabia','territory'=>'Dhahran','email'=>'f.alzahra@aramco.com','broad'=>'Engineering & Technology','specific'=>'Civil Engineering','faculty'=>'FT','year'=>2026,'status'=>'validated'],

            // Business & Finance
            ['title'=>'Mr.','first_name'=>'Agus','last_name'=>'Wibowo','job_title'=>'CEO','department'=>'Executive','institution'=>'PT Bank Mandiri Tbk','country'=>'Indonesia','territory'=>'Jakarta','email'=>'agus.wibowo@bankmandiri.co.id','broad'=>'Social Sciences & Management','specific'=>'Accounting & Finance','faculty'=>'FEB','year'=>2025,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Jennifer','last_name'=>'Chang','job_title'=>'Chief Financial Officer','department'=>'Finance','institution'=>'DBS Bank','country'=>'Singapore','territory'=>'Singapore','email'=>'j.chang@dbs.com','broad'=>'Social Sciences & Management','specific'=>'Accounting & Finance','faculty'=>'FEB','year'=>2025,'status'=>'locked'],
            ['title'=>'Mr.','first_name'=>'Ravi','last_name'=>'Menon','job_title'=>'Head of Strategy','department'=>'Strategy & Planning','institution'=>'Unilever Asia Pacific','country'=>'Singapore','territory'=>'Singapore','email'=>'r.menon@unilever.com','broad'=>'Social Sciences & Management','specific'=>'Business Administration','faculty'=>'FEB','year'=>2025,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Diana','last_name'=>'Kusuma','job_title'=>'Managing Director','department'=>'Corporate Banking','institution'=>'PT BCA Tbk','country'=>'Indonesia','territory'=>'Jakarta','email'=>'diana.kusuma@bca.co.id','broad'=>'Social Sciences & Management','specific'=>'Management','faculty'=>'FEB','year'=>2026,'status'=>'submitted'],
            ['title'=>'Mr.','first_name'=>'Alessandro','last_name'=>'Ferrari','job_title'=>'Regional Director','department'=>'APAC Region','institution'=>'McKinsey & Company','country'=>'Singapore','territory'=>'Singapore','email'=>'a.ferrari@mckinsey.com','broad'=>'Social Sciences & Management','specific'=>'Management','faculty'=>'FEB','year'=>2026,'status'=>'validated'],

            // Health & Pharma
            ['title'=>'Dr.','first_name'=>'Dewi','last_name'=>'Rahayu','job_title'=>'Medical Director','department'=>'Clinical Affairs','institution'=>'RS Cipto Mangunkusumo','country'=>'Indonesia','territory'=>'Jakarta','email'=>'dewi.rahayu@rscm.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Medicine & Surgery','faculty'=>'FK','year'=>2025,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Takeshi','last_name'=>'Nakamura','job_title'=>'Regional Medical Affairs Director','department'=>'Medical Affairs','institution'=>'Astellas Pharma Asia Pacific','country'=>'Japan','territory'=>'Tokyo','email'=>'t.nakamura@astellas.com','broad'=>'Life Sciences & Medicine','specific'=>'Pharmacology','faculty'=>'FK','year'=>2025,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Rachel','last_name'=>'Green','job_title'=>'Head of Public Health Programs','department'=>'Global Health','institution'=>'PATH International','country'=>'United States','territory'=>'Washington D.C.','email'=>'r.green@path.org','broad'=>'Life Sciences & Medicine','specific'=>'Public Health','faculty'=>'FKM','year'=>2026,'status'=>'submitted'],
            ['title'=>'Dr.','first_name'=>'Andi','last_name'=>'Prasetya','job_title'=>'VP Regulatory Affairs','department'=>'Regulatory','institution'=>'PT Kalbe Farma Tbk','country'=>'Indonesia','territory'=>'Jakarta','email'=>'andi.prasetya@kalbe.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Pharmacology','faculty'=>'FK','year'=>2026,'status'=>'validated'],

            // Agriculture & Fisheries
            ['title'=>'Mr.','first_name'=>'Surya','last_name'=>'Dharma','job_title'=>'Head of Agribusiness','department'=>'Agribusiness Division','institution'=>'PT SMART Tbk (Sinar Mas Agribusiness)','country'=>'Indonesia','territory'=>'Jakarta','email'=>'surya.dharma@smart-tbk.com','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPP','year'=>2025,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Wahyu','last_name'=>'Setiawan','job_title'=>'General Manager','department'=>'Aquaculture','institution'=>'PT Charoen Pokphand Indonesia','country'=>'Indonesia','territory'=>'Jakarta','email'=>'wahyu.setiawan@cpindo.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPIK','year'=>2025,'status'=>'locked'],
            ['title'=>'Ms.','first_name'=>'Melissa','last_name'=>'Wong','job_title'=>'Technical Director','department'=>'Marine Operations','institution'=>'Pacific Andes International Holdings','country'=>'Hong Kong','territory'=>'Hong Kong','email'=>'m.wong@pacandes.com','broad'=>'Natural Sciences','specific'=>'Marine Sciences','faculty'=>'FPIK','year'=>2026,'status'=>'submitted'],

            // Law & Government
            ['title'=>'Mr.','first_name'=>'Haryanto','last_name'=>'Susilo','job_title'=>'Senior Partner','department'=>'Corporate Law','institution'=>'Hadiputranto, Hadinoto & Partners (Baker McKenzie)','country'=>'Indonesia','territory'=>'Jakarta','email'=>'haryanto@bakermckenzie.com','broad'=>'Social Sciences & Management','specific'=>'Law','faculty'=>'FH','year'=>2025,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Melinda','last_name'=>'Hartono','job_title'=>'Head of Legal & Compliance','department'=>'Legal','institution'=>'PT Telkom Indonesia Tbk','country'=>'Indonesia','territory'=>'Bandung','email'=>'melinda.hartono@telkom.co.id','broad'=>'Social Sciences & Management','specific'=>'Law','faculty'=>'FH','year'=>2026,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Dimas','last_name'=>'Prabowo','job_title'=>'Director General','department'=>'Public Administration','institution'=>'Kementerian PAN-RB','country'=>'Indonesia','territory'=>'Jakarta','email'=>'dimas.prabowo@menpan.go.id','broad'=>'Social Sciences & Management','specific'=>'Public Administration','faculty'=>'FISIP','year'=>2025,'status'=>'locked'],

            // Psychology & Social
            ['title'=>'Ms.','first_name'=>'Anita','last_name'=>'Lestari','job_title'=>'Chief People Officer','department'=>'Human Resources','institution'=>'PT Astra International Tbk','country'=>'Indonesia','territory'=>'Jakarta','email'=>'anita.lestari@astra.co.id','broad'=>'Social Sciences & Management','specific'=>'Psychology','faculty'=>'FPSI','year'=>2025,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'George','last_name'=>'Murphy','job_title'=>'Head of Organizational Development','department'=>'HR & OD','institution'=>'Accenture ASEAN','country'=>'Singapore','territory'=>'Singapore','email'=>'g.murphy@accenture.com','broad'=>'Social Sciences & Management','specific'=>'Psychology','faculty'=>'FPSI','year'=>2026,'status'=>'submitted'],

            // Pascasarjana & Vokasi
            ['title'=>'Mr.','first_name'=>'Rizky','last_name'=>'Firmansyah','job_title'=>'Chief Digital Officer','department'=>'Digital Transformation','institution'=>'PT Gojek Indonesia','country'=>'Indonesia','territory'=>'Jakarta','email'=>'rizky.firmansyah@gojek.com','broad'=>'Engineering & Technology','specific'=>'Software Engineering','faculty'=>'SPS','year'=>2025,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Sari','last_name'=>'Indrawati','job_title'=>'VP Training & Development','department'=>'Human Capital','institution'=>'PT Krakatau Steel (Persero) Tbk','country'=>'Indonesia','territory'=>'Cilegon','email'=>'sari.indrawati@krakatausteel.com','broad'=>'Engineering & Technology','specific'=>'Materials Science','faculty'=>'SV','year'=>2026,'status'=>'submitted'],
            ['title'=>'Mr.','first_name'=>'Bambang','last_name'=>'Triatmodjo','job_title'=>'Regional Director','department'=>'Plantation','institution'=>'PT Perkebunan Nusantara','country'=>'Indonesia','territory'=>'Semarang','email'=>'bambang.t@ptpn.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPP','year'=>2025,'status'=>'validated'],

            // Indonesian employers and Central Java stakeholders
            ['title'=>'Mr.','first_name'=>'Rangga','last_name'=>'Pratama','job_title'=>'Head of Legal Affairs','department'=>'Legal','institution'=>'PT Kereta Api Indonesia (Persero)','country'=>'Indonesia','territory'=>'Bandung','email'=>'rangga.pratama@kai.id','broad'=>'Social Sciences & Management','specific'=>'Law','faculty'=>'FH','year'=>2023,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Mira','last_name'=>'Anggraini','job_title'=>'Regional Finance Manager','department'=>'Finance','institution'=>'Bank Jateng','country'=>'Indonesia','territory'=>'Semarang','email'=>'mira.anggraini@bankjateng.co.id','broad'=>'Social Sciences & Management','specific'=>'Accounting & Finance','faculty'=>'FEB','year'=>2023,'status'=>'validated'],
            ['title'=>'Ir.','first_name'=>'Bayu','last_name'=>'Nugraha','job_title'=>'Plant Engineering Manager','department'=>'Manufacturing','institution'=>'PT Toyota Motor Manufacturing Indonesia','country'=>'Indonesia','territory'=>'Karawang','email'=>'bayu.nugraha@toyota.co.id','broad'=>'Engineering & Technology','specific'=>'Mechanical Engineering','faculty'=>'FT','year'=>2023,'status'=>'locked'],
            ['title'=>'Dr.','first_name'=>'Niken','last_name'=>'Saraswati','job_title'=>'Clinical Operations Lead','department'=>'Medical Services','institution'=>'RSUP Dr. Kariadi Semarang','country'=>'Indonesia','territory'=>'Semarang','email'=>'niken.saraswati@rskariadi.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Medicine & Surgery','faculty'=>'FK','year'=>2023,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Dedi','last_name'=>'Kurnia','job_title'=>'Livestock Program Manager','department'=>'Agriculture Partnership','institution'=>'PT Japfa Comfeed Indonesia Tbk','country'=>'Indonesia','territory'=>'Sidoarjo','email'=>'dedi.kurnia@japfacomfeed.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPP','year'=>2023,'status'=>'submitted'],
            ['title'=>'Ms.','first_name'=>'Laras','last_name'=>'Puspita','job_title'=>'Cultural Program Coordinator','department'=>'Culture Office','institution'=>'Dinas Kebudayaan dan Pariwisata Kota Semarang','country'=>'Indonesia','territory'=>'Semarang','email'=>'laras.puspita@semarangkota.go.id','broad'=>'Arts & Humanities','specific'=>'History','faculty'=>'FIB','year'=>2023,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Yoga','last_name'=>'Prabawa','job_title'=>'Policy Analyst','department'=>'Regional Development Planning','institution'=>'Bappeda Provinsi Jawa Tengah','country'=>'Indonesia','territory'=>'Semarang','email'=>'yoga.prabawa@jatengprov.go.id','broad'=>'Social Sciences & Management','specific'=>'Public Administration','faculty'=>'FISIP','year'=>2023,'status'=>'need_revision'],
            ['title'=>'Ms.','first_name'=>'Citra','last_name'=>'Maulida','job_title'=>'Data Scientist','department'=>'Analytics','institution'=>'PT Telkom Indonesia Tbk','country'=>'Indonesia','territory'=>'Bandung','email'=>'citra.maulida@telkom.co.id','broad'=>'Natural Sciences','specific'=>'Statistics','faculty'=>'FSM','year'=>2023,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Ardian','last_name'=>'Saputro','job_title'=>'Public Health Program Manager','department'=>'Disease Prevention','institution'=>'Dinas Kesehatan Provinsi Jawa Tengah','country'=>'Indonesia','territory'=>'Semarang','email'=>'ardian.saputro@jatengprov.go.id','broad'=>'Life Sciences & Medicine','specific'=>'Public Health','faculty'=>'FKM','year'=>2023,'status'=>'locked'],
            ['title'=>'Ms.','first_name'=>'Puspita','last_name'=>'Wardhani','job_title'=>'Marine Conservation Manager','department'=>'Marine Program','institution'=>'Kementerian Kelautan dan Perikanan','country'=>'Indonesia','territory'=>'Jakarta','email'=>'puspita.wardhani@kkp.go.id','broad'=>'Natural Sciences','specific'=>'Marine Sciences','faculty'=>'FPIK','year'=>2023,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Nabila','last_name'=>'Safitri','job_title'=>'People Analytics Manager','department'=>'Human Capital','institution'=>'PT Bank Rakyat Indonesia Tbk','country'=>'Indonesia','territory'=>'Jakarta','email'=>'nabila.safitri@bri.co.id','broad'=>'Social Sciences & Management','specific'=>'Psychology','faculty'=>'FPSI','year'=>2023,'status'=>'submitted'],
            ['title'=>'Mr.','first_name'=>'Taufik','last_name'=>'Herlambang','job_title'=>'Sustainability Director','department'=>'Corporate Strategy','institution'=>'PT Pupuk Indonesia (Persero)','country'=>'Indonesia','territory'=>'Jakarta','email'=>'taufik.herlambang@pupuk-indonesia.com','broad'=>'Natural Sciences','specific'=>'Environmental Sciences','faculty'=>'SPS','year'=>2023,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Rizka','last_name'=>'Amalia','job_title'=>'Applied Logistics Manager','department'=>'Supply Chain','institution'=>'PT Pos Indonesia (Persero)','country'=>'Indonesia','territory'=>'Bandung','email'=>'rizka.amalia@posindonesia.co.id','broad'=>'Engineering & Technology','specific'=>'Industrial Engineering','faculty'=>'SV','year'=>2023,'status'=>'draft'],

            ['title'=>'Mr.','first_name'=>'Fahmi','last_name'=>'Ramadhan','job_title'=>'Corporate Counsel','department'=>'Legal and Compliance','institution'=>'PT Semen Indonesia (Persero) Tbk','country'=>'Indonesia','territory'=>'Gresik','email'=>'fahmi.ramadhan@sig.id','broad'=>'Social Sciences & Management','specific'=>'Law','faculty'=>'FH','year'=>2024,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Anisa','last_name'=>'Putri','job_title'=>'Investment Banking Manager','department'=>'Corporate Finance','institution'=>'PT Danareksa (Persero)','country'=>'Indonesia','territory'=>'Jakarta','email'=>'anisa.putri@danareksa.co.id','broad'=>'Social Sciences & Management','specific'=>'Accounting & Finance','faculty'=>'FEB','year'=>2024,'status'=>'submitted'],
            ['title'=>'Ir.','first_name'=>'Yudha','last_name'=>'Setiawan','job_title'=>'Power System Planning Manager','department'=>'System Planning','institution'=>'PT PLN (Persero) UIP JBT','country'=>'Indonesia','territory'=>'Semarang','email'=>'yudha.setiawan@pln.co.id','broad'=>'Engineering & Technology','specific'=>'Electrical & Electronic Engineering','faculty'=>'FT','year'=>2024,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Farida','last_name'=>'Kusumawati','job_title'=>'Hospital Quality Director','department'=>'Quality and Safety','institution'=>'RS Nasional Diponegoro','country'=>'Indonesia','territory'=>'Semarang','email'=>'farida.kusumawati@rsnd.undip.ac.id','broad'=>'Life Sciences & Medicine','specific'=>'Medicine & Surgery','faculty'=>'FK','year'=>2024,'status'=>'locked'],
            ['title'=>'Mr.','first_name'=>'Wicaksono','last_name'=>'Prasetyo','job_title'=>'Agronomy Lead','department'=>'Plantation Operations','institution'=>'PT Perkebunan Nusantara I Regional 3','country'=>'Indonesia','territory'=>'Semarang','email'=>'wicaksono.prasetyo@ptpn.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPP','year'=>2024,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Sekar','last_name'=>'Arum','job_title'=>'Museum Education Manager','department'=>'Public Program','institution'=>'Museum Nasional Indonesia','country'=>'Indonesia','territory'=>'Jakarta','email'=>'sekar.arum@museumnasional.or.id','broad'=>'Arts & Humanities','specific'=>'Archaeology','faculty'=>'FIB','year'=>2024,'status'=>'submitted'],
            ['title'=>'Mr.','first_name'=>'Galih','last_name'=>'Wibisana','job_title'=>'Government Relations Lead','department'=>'External Affairs','institution'=>'PT Kawasan Industri Kendal','country'=>'Indonesia','territory'=>'Kendal','email'=>'galih.wibisana@kik.co.id','broad'=>'Social Sciences & Management','specific'=>'Political Science','faculty'=>'FISIP','year'=>2024,'status'=>'validated'],
            ['title'=>'Ms.','first_name'=>'Dewanti','last_name'=>'Utami','job_title'=>'Meteorological Data Analyst','department'=>'Climate Services','institution'=>'BMKG Stasiun Klimatologi Jawa Tengah','country'=>'Indonesia','territory'=>'Semarang','email'=>'dewanti.utami@bmkg.go.id','broad'=>'Natural Sciences','specific'=>'Meteorology','faculty'=>'FSM','year'=>2024,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Hafiz','last_name'=>'Maulana','job_title'=>'Health Promotion Coordinator','department'=>'Community Health','institution'=>'Kementerian Kesehatan RI','country'=>'Indonesia','territory'=>'Jakarta','email'=>'hafiz.maulana@kemkes.go.id','broad'=>'Life Sciences & Medicine','specific'=>'Public Health','faculty'=>'FKM','year'=>2024,'status'=>'need_revision'],
            ['title'=>'Ms.','first_name'=>'Nurlaila','last_name'=>'Fitri','job_title'=>'Aquaculture Business Manager','department'=>'Shrimp Farming','institution'=>'PT Suri Tani Pemuka','country'=>'Indonesia','territory'=>'Banyuwangi','email'=>'nurlaila.fitri@stp.cp.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPIK','year'=>2024,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Reza','last_name'=>'Firmansyah','job_title'=>'Talent Development Lead','department'=>'Human Resources','institution'=>'PT Paragon Technology and Innovation','country'=>'Indonesia','territory'=>'Tangerang','email'=>'reza.firmansyah@paragon-innovation.com','broad'=>'Social Sciences & Management','specific'=>'Psychology','faculty'=>'FPSI','year'=>2024,'status'=>'submitted'],
            ['title'=>'Ms.','first_name'=>'Mutiara','last_name'=>'Ningtyas','job_title'=>'ESG Reporting Manager','department'=>'Sustainability','institution'=>'PT Bank Negara Indonesia Tbk','country'=>'Indonesia','territory'=>'Jakarta','email'=>'mutiara.ningtyas@bni.co.id','broad'=>'Social Sciences & Management','specific'=>'Management','faculty'=>'SPS','year'=>2024,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Agung','last_name'=>'Pambudi','job_title'=>'Industrial Automation Supervisor','department'=>'Production Engineering','institution'=>'PT Kubota Indonesia','country'=>'Indonesia','territory'=>'Semarang','email'=>'agung.pambudi@kubota.co.id','broad'=>'Engineering & Technology','specific'=>'Mechanical Engineering','faculty'=>'SV','year'=>2024,'status'=>'locked'],

            ['title'=>'Ms.','first_name'=>'Putri','last_name'=>'Handayani','job_title'=>'Digital Product Manager','department'=>'Product','institution'=>'PT Tokopedia','country'=>'Indonesia','territory'=>'Jakarta','email'=>'putri.handayani@tokopedia.com','broad'=>'Engineering & Technology','specific'=>'Software Engineering','faculty'=>'FT','year'=>2025,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Damar','last_name'=>'Jatmiko','job_title'=>'Regional Development Analyst','department'=>'Urban Planning','institution'=>'Pemerintah Kota Semarang','country'=>'Indonesia','territory'=>'Semarang','email'=>'damar.jatmiko@semarangkota.go.id','broad'=>'Social Sciences & Management','specific'=>'Public Administration','faculty'=>'FISIP','year'=>2025,'status'=>'submitted'],
            ['title'=>'Ms.','first_name'=>'Hana','last_name'=>'Paramitha','job_title'=>'Senior Research Chemist','department'=>'Product Development','institution'=>'PT Bio Farma (Persero)','country'=>'Indonesia','territory'=>'Bandung','email'=>'hana.paramitha@biofarma.co.id','broad'=>'Natural Sciences','specific'=>'Chemistry','faculty'=>'FSM','year'=>2026,'status'=>'validated'],
            ['title'=>'Mr.','first_name'=>'Raka','last_name'=>'Wiratama','job_title'=>'Port Operations Manager','department'=>'Marine Operations','institution'=>'PT Pelabuhan Indonesia (Persero)','country'=>'Indonesia','territory'=>'Semarang','email'=>'raka.wiratama@pelindo.co.id','broad'=>'Natural Sciences','specific'=>'Marine Sciences','faculty'=>'FPIK','year'=>2026,'status'=>'submitted'],
        ];

        $academic = $this->expandPeerRows($academic, 'academic', 750);
        $employer = $this->expandPeerRows($employer, 'employer', 750);

        $createdBy = $adminUser?->id ?? 1;

        $broadToIndustry = [
            'Engineering & Technology'     => 'Engineering',
            'Life Sciences & Medicine'     => 'Health/Medical',
            'Natural Sciences'             => 'R&D/Science',
            'Social Sciences & Management' => 'Consulting/Professional Service',
            'Arts & Humanities'            => 'Media/Advertising',
        ];

        foreach (['academic' => $academic, 'employer' => $employer] as $typeStr => $dataset) {
            foreach ($dataset as $row) {
                $faculty = $faculties[$row['faculty']] ?? null;
                if (!$faculty) continue;

                [$broadId, $specificId, $broadOther, $specificOther] = $resolveSubject($typeStr, $row['broad'], $row['specific']);

                $baseRecord = [
                    'faculty_id'            => $faculty->id,
                    'source_faculty_id'     => $faculty->id,
                    'year'                  => $row['year'],
                    'peer_type'             => $typeStr,
                    'title'                 => $row['title'],
                    'first_name'            => $row['first_name'],
                    'last_name'             => $row['last_name'],
                    'full_name'             => trim("{$row['title']} {$row['first_name']} {$row['last_name']}"),
                    'country'               => $row['country'],
                    'email'                 => $row['email'] ?? null,
                    'phone'                 => $row['phone'] ?? null,
                    'notes'                 => $row['notes'] ?? null,
                    'status'                => $row['status'],
                    'broad_subject_id'      => $broadId,
                    'broad_subject_other'   => $broadOther,
                    'specific_subject_id'   => $specificId,
                    'specific_subject_other'=> $specificOther,
                    'created_by'            => $createdBy,
                    'updated_by'            => $createdBy,
                ];

                if ($typeStr === 'employer') {
                    $position = self::classifyPosition($row['job_title']);

                    PeerRecord::create(array_merge($baseRecord, [
                        'position'       => $position === 'Other' ? null : $position,
                        'position_other' => $position === 'Other' ? $row['job_title'] : null,
                        'company'        => $row['institution'],
                        'industry'       => $broadToIndustry[$row['broad']] ?? 'Other',
                    ]));
                } else {
                    $jobTitle = self::classifyJobTitle($row['job_title']);

                    PeerRecord::create(array_merge($baseRecord, [
                        'job_title'       => $jobTitle === 'Other' ? null : $jobTitle,
                        'job_title_other' => $jobTitle === 'Other' ? $row['job_title'] : null,
                        'department'      => $row['department'] ?? null,
                        'institution'     => $row['institution'],
                        'territory'       => $row['territory'] ?? null,
                    ]));
                }
            }
        }
    }

    private function expandPeerRows(array $rows, string $peerType, int $targetCount): array
    {
        if (count($rows) >= $targetCount) {
            return $rows;
        }

        // ── Name pools ───────────────────────────────────────────────────────
        $indoFirst = [
            'Adi','Agus','Ahmad','Aldi','Andi','Anindya','Arief','Arif','Ayu','Aziz',
            'Bagus','Bambang','Bayu','Budi','Citra','Damar','Dewi','Dian','Dimas','Dwi',
            'Eka','Eko','Fadhil','Fahmi','Fajar','Farida','Galih','Gilang','Hadi','Hana',
            'Hendra','Ilham','Indah','Intan','Irfan','Joko','Kartika','Laras','Lestari',
            'Maya','Mega','Mira','Mutiara','Nabila','Nadia','Niken','Nugroho','Putri',
            'Raka','Rangga','Ratih','Reza','Rina','Rizki','Rizky','Sari','Sekar',
            'Sri','Surya','Taufik','Teguh','Ulfa','Wahyu','Wulan','Yudha','Yusuf','Zahra',
        ];
        $indoLast = [
            'Adinata','Amalia','Anggraini','Ardiansyah','Cahyadi','Cahyani','Dewantara',
            'Firmansyah','Handayani','Herlambang','Hidayat','Jatmiko','Kartika','Kurniawan',
            'Kusuma','Laksana','Lestari','Mahendra','Maulana','Ningrum','Nugraha',
            'Pamungkas','Permana','Prabawa','Prakoso','Prasetyo','Pratama','Prawira',
            'Puspitasari','Putra','Rahardjo','Rahayu','Ramadhan','Saputra','Saraswati',
            'Setiawan','Siregar','Sulistyo','Susanto','Syahputra','Utami','Wardhana',
            'Wibisana','Wibowo','Widodo','Wijaya','Wiratama','Wulandari','Yulianto','Zulkifli',
        ];
        $intlFirst = [
            'Aisha','Alessandro','Ali','Anna','Carlos','Chen','David','Elena','Emma',
            'Fatima','Hans','Hiroshi','James','Jean','Jennifer','Johan','Kenji','Laura',
            'Li','Liang','Maria','Michael','Mohammed','Nguyen','Nina','Priya','Rachel',
            'Rajesh','Robert','Sara','Sarah','Sophie','Thomas','Tomás','Wang','Wei','Yuki',
        ];
        $intlLast = [
            'Al-Rashid','Anderson','Berg','Brown','Chang','Chen','Dupont','Ferrari',
            'Garcia','González','Green','Hansen','Johnson','Kim','Kumar','Laurent',
            'Lee','Li','Liu','Martinez','Menon','Müller','Murphy','Nair','Nielsen',
            'Park','Patel','Rahman','Schmidt','Singh','Smith','Tanaka','Thompson',
            'Yamamoto','Yang','Zhang',
        ];

        // ── Weighted status pool (realistic: most validated/submitted, few outliers) ──
        $statusPool = array_merge(
            array_fill(0, 38, 'validated'),
            array_fill(0, 24, 'submitted'),
            array_fill(0, 18, 'locked'),
            array_fill(0, 12, 'draft'),
            array_fill(0, 8,  'need_revision')
        );

        // ── Weighted year pool (skewed recent, outlier years via separate roll) ──
        $yearPool = array_merge(
            array_fill(0, 35, 2025),
            array_fill(0, 30, 2024),
            array_fill(0, 18, 2023),
            array_fill(0, 10, 2026),
            array_fill(0, 5,  2022)
        );
        $outlierYears = [2019, 2020, 2021];

        // ── Title pools (weighted) ───────────────────────────────────────────
        $titlePool = $peerType === 'academic'
            ? $this->weightedPool(['Prof.' => 22, 'Dr.' => 38, 'Prof. Dr.' => 10, 'Assoc. Prof.' => 14, 'Dr. Ir.' => 9, 'Ir.' => 4, 'Dra.' => 3])
            : $this->weightedPool(['Mr.' => 30, 'Ms.' => 28, 'Mrs.' => 10, 'Ir.' => 12, 'Dr.' => 12, 'Drs.' => 5, 'Dra.' => 3]);

        // ── Profiles (faculty → subject → job pool) ──────────────────────────
        $profiles = [
            ['faculty'=>'FH','broad'=>'Social Sciences & Management','specific'=>'Law',
                'academic_department'=>'Faculty of Law','employer_department'=>'Legal and Compliance',
                'academic_jobs'=>['Professor of Constitutional Law','Lecturer in Business Law','Associate Professor of Criminal Law','Senior Researcher in International Law','Lecturer in Administrative Law','Adjunct Professor of Environmental Law'],
                'employer_jobs'=>['Corporate Counsel','Head of Legal Affairs','Compliance Manager','Senior Legal Advisor','Contract Management Lead','General Counsel']],
            ['faculty'=>'FEB','broad'=>'Social Sciences & Management','specific'=>'Accounting & Finance',
                'academic_department'=>'Accounting and Finance','employer_department'=>'Finance',
                'academic_jobs'=>['Professor of Finance','Lecturer in Accounting','Associate Professor of Economics','Researcher in Capital Markets','Lecturer in Financial Management','Assistant Professor of Taxation'],
                'employer_jobs'=>['Finance Manager','Investment Analyst','Corporate Banking Lead','Chief Financial Officer','Treasury Manager','Head of Internal Audit']],
            ['faculty'=>'FT','broad'=>'Engineering & Technology','specific'=>'Civil Engineering',
                'academic_department'=>'Civil Engineering','employer_department'=>'Engineering',
                'academic_jobs'=>['Professor of Civil Engineering','Lecturer in Infrastructure Engineering','Researcher in Coastal Engineering','Associate Professor of Structural Analysis','Lecturer in Geotechnics','Assistant Professor of Transportation Engineering'],
                'employer_jobs'=>['Project Engineering Manager','Infrastructure Lead','Construction Planning Manager','Site Engineer Supervisor','Technical Director Civil','Senior Structural Engineer']],
            ['faculty'=>'FK','broad'=>'Life Sciences & Medicine','specific'=>'Medicine & Surgery',
                'academic_department'=>'Medical Sciences','employer_department'=>'Medical Services',
                'academic_jobs'=>['Clinical Lecturer','Professor of Internal Medicine','Researcher in Tropical Medicine','Associate Professor of Surgery','Lecturer in Pathology','Assistant Professor of Neurology'],
                'employer_jobs'=>['Medical Director','Clinical Operations Lead','Hospital Quality Manager','Chief Medical Officer','Clinical Research Coordinator','Head of Specialist Clinic']],
            ['faculty'=>'FPP','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences',
                'academic_department'=>'Animal and Agricultural Sciences','employer_department'=>'Agribusiness',
                'academic_jobs'=>['Professor of Animal Nutrition','Lecturer in Agribusiness','Researcher in Food Sciences','Associate Professor of Crop Science','Lecturer in Soil Science','Assistant Professor of Horticulture'],
                'employer_jobs'=>['Agronomy Lead','Livestock Program Manager','Agribusiness Manager','Food Technology Director','Supply Chain Agri Manager','Quality Assurance Manager Agri']],
            ['faculty'=>'FIB','broad'=>'Arts & Humanities','specific'=>'Languages & Literature',
                'academic_department'=>'Humanities','employer_department'=>'Culture Program',
                'academic_jobs'=>['Professor of Indonesian Literature','Lecturer in History','Researcher in Cultural Studies','Associate Professor of Linguistics','Lecturer in Archaeology','Assistant Professor of Comparative Literature'],
                'employer_jobs'=>['Cultural Program Coordinator','Museum Education Manager','Content and Heritage Manager','Editorial Director','Research Communications Manager','Curator of Cultural Collections']],
            ['faculty'=>'FISIP','broad'=>'Social Sciences & Management','specific'=>'Public Administration',
                'academic_department'=>'Public Administration','employer_department'=>'Policy and Government Relations',
                'academic_jobs'=>['Professor of Public Policy','Lecturer in Political Science','Researcher in Governance','Associate Professor of International Relations','Lecturer in Sociology','Assistant Professor of Development Studies'],
                'employer_jobs'=>['Policy Analyst','Government Relations Lead','Regional Development Analyst','Strategic Policy Advisor','Public Affairs Manager','Legislative Affairs Coordinator']],
            ['faculty'=>'FSM','broad'=>'Natural Sciences','specific'=>'Statistics',
                'academic_department'=>'Statistics and Data Science','employer_department'=>'Analytics',
                'academic_jobs'=>['Professor of Statistics','Lecturer in Data Science','Researcher in Applied Mathematics','Associate Professor of Computational Science','Lecturer in Bioinformatics','Assistant Professor of Machine Learning'],
                'employer_jobs'=>['Data Scientist','Business Intelligence Manager','Research Data Analyst','Quantitative Analyst','AI Research Lead','Chief Data Officer']],
            ['faculty'=>'FKM','broad'=>'Life Sciences & Medicine','specific'=>'Public Health',
                'academic_department'=>'Public Health','employer_department'=>'Health Program',
                'academic_jobs'=>['Professor of Epidemiology','Lecturer in Occupational Health','Public Health Researcher','Associate Professor of Health Policy','Lecturer in Biostatistics','Assistant Professor of Community Nutrition'],
                'employer_jobs'=>['Public Health Program Manager','Health Promotion Coordinator','Disease Prevention Lead','Community Health Director','Global Health Advisor','Epidemiologist Program Officer']],
            ['faculty'=>'FPIK','broad'=>'Natural Sciences','specific'=>'Marine Sciences',
                'academic_department'=>'Marine Science','employer_department'=>'Marine Operations',
                'academic_jobs'=>['Professor of Marine Science','Lecturer in Aquaculture','Researcher in Coastal Resources','Associate Professor of Oceanography','Lecturer in Fisheries Management','Assistant Professor of Marine Biotechnology'],
                'employer_jobs'=>['Marine Conservation Manager','Aquaculture Business Manager','Port Operations Manager','Marine Environmental Officer','Fisheries Program Lead','Coastal Resource Planner']],
            ['faculty'=>'FPSI','broad'=>'Social Sciences & Management','specific'=>'Psychology',
                'academic_department'=>'Psychology','employer_department'=>'Human Capital',
                'academic_jobs'=>['Clinical Psychologist and Lecturer','Lecturer in Organizational Psychology','Researcher in Educational Psychology','Associate Professor of Cognitive Science','Lecturer in Social Psychology','Assistant Professor of Neuropsychology'],
                'employer_jobs'=>['People Analytics Manager','Talent Development Lead','Organizational Development Manager','Chief People Officer','HR Business Partner Lead','Workforce Planning Manager']],
            ['faculty'=>'SPS','broad'=>'Natural Sciences','specific'=>'Environmental Sciences',
                'academic_department'=>'Graduate School','employer_department'=>'Sustainability',
                'academic_jobs'=>['Professor of Environmental Governance','Lecturer in Development Studies','Researcher in Sustainability Science','Associate Professor of Climate Science','Lecturer in Environmental Policy','Assistant Professor of Urban Ecology'],
                'employer_jobs'=>['Sustainability Director','ESG Reporting Manager','Strategic Planning Manager','Climate Strategy Advisor','Green Finance Coordinator','Carbon Accounting Lead']],
            ['faculty'=>'SV','broad'=>'Engineering & Technology','specific'=>'Industrial Engineering',
                'academic_department'=>'Applied Technology','employer_department'=>'Operations',
                'academic_jobs'=>['Lecturer of Applied Engineering','Vocational Education Lecturer','Researcher in Industrial Technology','Instructor in Manufacturing Systems','Lecturer in Quality Engineering','Applied Technology Researcher'],
                'employer_jobs'=>['Industrial Automation Supervisor','Applied Logistics Manager','Operations Excellence Lead','Lean Manufacturing Manager','Production Systems Engineer','Process Improvement Specialist']],
        ];

        // ── Org pools: Indonesia ────────────────────────────────────────────
        $academicOrgsIndo = [
            ['institution'=>'Universitas Diponegoro','country'=>'Indonesia','territory'=>'Semarang','domain'=>'undip.ac.id'],
            ['institution'=>'Universitas Indonesia','country'=>'Indonesia','territory'=>'Depok','domain'=>'ui.ac.id'],
            ['institution'=>'Universitas Gadjah Mada','country'=>'Indonesia','territory'=>'Yogyakarta','domain'=>'ugm.ac.id'],
            ['institution'=>'Institut Teknologi Bandung','country'=>'Indonesia','territory'=>'Bandung','domain'=>'itb.ac.id'],
            ['institution'=>'Institut Teknologi Sepuluh Nopember','country'=>'Indonesia','territory'=>'Surabaya','domain'=>'its.ac.id'],
            ['institution'=>'IPB University','country'=>'Indonesia','territory'=>'Bogor','domain'=>'ipb.ac.id'],
            ['institution'=>'Universitas Airlangga','country'=>'Indonesia','territory'=>'Surabaya','domain'=>'unair.ac.id'],
            ['institution'=>'Universitas Padjadjaran','country'=>'Indonesia','territory'=>'Bandung','domain'=>'unpad.ac.id'],
            ['institution'=>'Universitas Sebelas Maret','country'=>'Indonesia','territory'=>'Surakarta','domain'=>'uns.ac.id'],
            ['institution'=>'Universitas Negeri Semarang','country'=>'Indonesia','territory'=>'Semarang','domain'=>'unnes.ac.id'],
            ['institution'=>'Universitas Brawijaya','country'=>'Indonesia','territory'=>'Malang','domain'=>'ub.ac.id'],
            ['institution'=>'Universitas Hasanuddin','country'=>'Indonesia','territory'=>'Makassar','domain'=>'unhas.ac.id'],
            ['institution'=>'Universitas Udayana','country'=>'Indonesia','territory'=>'Denpasar','domain'=>'unud.ac.id'],
            ['institution'=>'BRIN','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'brin.go.id'],
            ['institution'=>'Universitas Negeri Yogyakarta','country'=>'Indonesia','territory'=>'Yogyakarta','domain'=>'uny.ac.id'],
            ['institution'=>'Universitas Lambung Mangkurat','country'=>'Indonesia','territory'=>'Banjarmasin','domain'=>'ulm.ac.id'],
            ['institution'=>'Universitas Syiah Kuala','country'=>'Indonesia','territory'=>'Banda Aceh','domain'=>'usk.ac.id'],
            ['institution'=>'Universitas Sumatera Utara','country'=>'Indonesia','territory'=>'Medan','domain'=>'usu.ac.id'],
            ['institution'=>'Politeknik Negeri Semarang','country'=>'Indonesia','territory'=>'Semarang','domain'=>'polines.ac.id'],
            ['institution'=>'Universitas Muhammadiyah Yogyakarta','country'=>'Indonesia','territory'=>'Yogyakarta','domain'=>'umy.ac.id'],
        ];

        // ── Org pools: International ────────────────────────────────────────
        $academicOrgsIntl = [
            ['institution'=>'University of Cambridge','country'=>'United Kingdom','territory'=>'Cambridge','domain'=>'cam.ac.uk'],
            ['institution'=>'Massachusetts Institute of Technology','country'=>'United States','territory'=>'Massachusetts','domain'=>'mit.edu'],
            ['institution'=>'University of Oxford','country'=>'United Kingdom','territory'=>'Oxford','domain'=>'ox.ac.uk'],
            ['institution'=>'National University of Singapore','country'=>'Singapore','territory'=>'Singapore','domain'=>'nus.edu.sg'],
            ['institution'=>'University of Tokyo','country'=>'Japan','territory'=>'Tokyo','domain'=>'u-tokyo.ac.jp'],
            ['institution'=>'Seoul National University','country'=>'South Korea','territory'=>'Seoul','domain'=>'snu.ac.kr'],
            ['institution'=>'Tsinghua University','country'=>'China','territory'=>'Beijing','domain'=>'tsinghua.edu.cn'],
            ['institution'=>'Peking University','country'=>'China','territory'=>'Beijing','domain'=>'pku.edu.cn'],
            ['institution'=>'University of Melbourne','country'=>'Australia','territory'=>'Victoria','domain'=>'unimelb.edu.au'],
            ['institution'=>'University of Queensland','country'=>'Australia','territory'=>'Queensland','domain'=>'uq.edu.au'],
            ['institution'=>'Wageningen University','country'=>'Netherlands','territory'=>'Wageningen','domain'=>'wur.nl'],
            ['institution'=>'Technical University of Denmark','country'=>'Denmark','territory'=>'Lyngby','domain'=>'dtu.dk'],
            ['institution'=>'RWTH Aachen University','country'=>'Germany','territory'=>'Aachen','domain'=>'rwth-aachen.de'],
            ['institution'=>'Mahidol University','country'=>'Thailand','territory'=>'Bangkok','domain'=>'mahidol.ac.th'],
            ['institution'=>'Universiti Malaya','country'=>'Malaysia','territory'=>'Kuala Lumpur','domain'=>'um.edu.my'],
            ['institution'=>'Universiti Sains Malaysia','country'=>'Malaysia','territory'=>'Penang','domain'=>'usm.my'],
            ['institution'=>'University of the Philippines','country'=>'Philippines','territory'=>'Quezon City','domain'=>'up.edu.ph'],
            ['institution'=>'Indian Institute of Technology Delhi','country'=>'India','territory'=>'Delhi','domain'=>'iitd.ac.in'],
            ['institution'=>'Kasetsart University','country'=>'Thailand','territory'=>'Bangkok','domain'=>'ku.ac.th'],
            ['institution'=>'Chulalongkorn University','country'=>'Thailand','territory'=>'Bangkok','domain'=>'chula.ac.th'],
            ['institution'=>'Ghent University','country'=>'Belgium','territory'=>'Ghent','domain'=>'ugent.be'],
            ['institution'=>'Can Tho University','country'=>'Vietnam','territory'=>'Can Tho','domain'=>'ctu.edu.vn'],
            ['institution'=>'Hanoi University of Science and Technology','country'=>'Vietnam','territory'=>'Hanoi','domain'=>'hust.edu.vn'],
            ['institution'=>'Osaka University','country'=>'Japan','territory'=>'Osaka','domain'=>'osaka-u.ac.jp'],
            ['institution'=>'University of Auckland','country'=>'New Zealand','territory'=>'Auckland','domain'=>'auckland.ac.nz'],
        ];

        $employerOrgsIndo = [
            ['institution'=>'RSUP Dr. Kariadi Semarang','country'=>'Indonesia','territory'=>'Semarang','domain'=>'rskariadi.co.id'],
            ['institution'=>'RS Nasional Diponegoro','country'=>'Indonesia','territory'=>'Semarang','domain'=>'rsnd.undip.ac.id'],
            ['institution'=>'PT Telkom Indonesia Tbk','country'=>'Indonesia','territory'=>'Bandung','domain'=>'telkom.co.id'],
            ['institution'=>'PT PLN (Persero)','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'pln.co.id'],
            ['institution'=>'Bank Jateng','country'=>'Indonesia','territory'=>'Semarang','domain'=>'bankjateng.co.id'],
            ['institution'=>'PT Bank Mandiri Tbk','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'bankmandiri.co.id'],
            ['institution'=>'PT Pertamina (Persero)','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'pertamina.com'],
            ['institution'=>'PT Pelabuhan Indonesia (Persero)','country'=>'Indonesia','territory'=>'Semarang','domain'=>'pelindo.co.id'],
            ['institution'=>'Kementerian Kelautan dan Perikanan','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'kkp.go.id'],
            ['institution'=>'Pemerintah Provinsi Jawa Tengah','country'=>'Indonesia','territory'=>'Semarang','domain'=>'jatengprov.go.id'],
            ['institution'=>'PT Paragon Technology and Innovation','country'=>'Indonesia','territory'=>'Tangerang','domain'=>'paragon-innovation.com'],
            ['institution'=>'PT Bio Farma (Persero)','country'=>'Indonesia','territory'=>'Bandung','domain'=>'biofarma.co.id'],
            ['institution'=>'PT Kawasan Industri Kendal','country'=>'Indonesia','territory'=>'Kendal','domain'=>'kik.co.id'],
            ['institution'=>'PT Astra International Tbk','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'astra.co.id'],
            ['institution'=>'PT Bank Rakyat Indonesia Tbk','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'bri.co.id'],
            ['institution'=>'PT Bank Negara Indonesia Tbk','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'bni.co.id'],
            ['institution'=>'PT Gojek Indonesia','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'gojek.com'],
            ['institution'=>'PT Tokopedia','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'tokopedia.com'],
            ['institution'=>'PT Kalbe Farma Tbk','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'kalbe.co.id'],
            ['institution'=>'RSUP Dr. Sardjito','country'=>'Indonesia','territory'=>'Yogyakarta','domain'=>'rsardjito.co.id'],
            ['institution'=>'Dinas Kesehatan Provinsi Jawa Tengah','country'=>'Indonesia','territory'=>'Semarang','domain'=>'jatengprov.go.id'],
            ['institution'=>'PT Krakatau Steel (Persero) Tbk','country'=>'Indonesia','territory'=>'Cilegon','domain'=>'krakatausteel.com'],
            ['institution'=>'PT Pupuk Indonesia (Persero)','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'pupuk-indonesia.com'],
            ['institution'=>'PT Kereta Api Indonesia (Persero)','country'=>'Indonesia','territory'=>'Bandung','domain'=>'kai.id'],
            ['institution'=>'Pemerintah Kota Semarang','country'=>'Indonesia','territory'=>'Semarang','domain'=>'semarangkota.go.id'],
            ['institution'=>'BMKG','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'bmkg.go.id'],
            ['institution'=>'PT Semen Indonesia (Persero) Tbk','country'=>'Indonesia','territory'=>'Gresik','domain'=>'sig.id'],
            ['institution'=>'PT Pos Indonesia (Persero)','country'=>'Indonesia','territory'=>'Bandung','domain'=>'posindonesia.co.id'],
            ['institution'=>'PT Perkebunan Nusantara','country'=>'Indonesia','territory'=>'Jakarta','domain'=>'ptpn.co.id'],
        ];

        $employerOrgsIntl = [
            ['institution'=>'Shell International','country'=>'Netherlands','territory'=>'The Hague','domain'=>'shell.com'],
            ['institution'=>'Unilever Asia Pacific','country'=>'Singapore','territory'=>'Singapore','domain'=>'unilever.com'],
            ['institution'=>'DBS Bank','country'=>'Singapore','territory'=>'Singapore','domain'=>'dbs.com'],
            ['institution'=>'McKinsey & Company','country'=>'Singapore','territory'=>'Singapore','domain'=>'mckinsey.com'],
            ['institution'=>'Astellas Pharma Asia Pacific','country'=>'Japan','territory'=>'Tokyo','domain'=>'astellas.com'],
            ['institution'=>'Samsung Electronics','country'=>'South Korea','territory'=>'Suwon','domain'=>'samsung.com'],
            ['institution'=>'Accenture ASEAN','country'=>'Singapore','territory'=>'Singapore','domain'=>'accenture.com'],
            ['institution'=>'Infosys Limited','country'=>'India','territory'=>'Bangalore','domain'=>'infosys.com'],
            ['institution'=>'PATH International','country'=>'United States','territory'=>'Washington D.C.','domain'=>'path.org'],
            ['institution'=>'Pacific Andes International Holdings','country'=>'Hong Kong','territory'=>'Hong Kong','domain'=>'pacandes.com'],
            ['institution'=>'Aramco','country'=>'Saudi Arabia','territory'=>'Dhahran','domain'=>'aramco.com'],
            ['institution'=>'Asian Development Bank','country'=>'Philippines','territory'=>'Manila','domain'=>'adb.org'],
            ['institution'=>'FAO Asia Pacific','country'=>'Thailand','territory'=>'Bangkok','domain'=>'fao.org'],
            ['institution'=>'WHO Regional Office for South-East Asia','country'=>'India','territory'=>'Delhi','domain'=>'who.int'],
            ['institution'=>'World Bank Group','country'=>'United States','territory'=>'Washington D.C.','domain'=>'worldbank.org'],
            ['institution'=>'USAID','country'=>'United States','territory'=>'Washington D.C.','domain'=>'usaid.gov'],
        ];

        $notesPool = [
            'Referral dari kerjasama bilateral UNDIP.',
            'Direkomendasikan oleh Dekan Fakultas.',
            'Pernah menjadi visiting lecturer di UNDIP.',
            'Kontak melalui program joint research.',
            'Alumni program doktor UNDIP.',
            'Partner penelitian hibah DRTPM.',
            'Referral dari konferensi internasional.',
            'Data belum terverifikasi lengkap — menunggu konfirmasi.',
            'Menunggu konfirmasi email dari bersangkutan.',
            'Diidentifikasi dari publikasi bersama di Scopus.',
            'Kontribusi sebagai reviewer jurnal UNDIP.',
            'Rekomendasi dari program Merdeka Belajar Kampus Merdeka.',
        ];

        $start        = count($rows);
        $indoOrgs     = $peerType === 'academic' ? $academicOrgsIndo : $employerOrgsIndo;
        $intlOrgs     = $peerType === 'academic' ? $academicOrgsIntl : $employerOrgsIntl;
        $lastIndoIdx  = count($indoOrgs) - 1;
        $lastIntlIdx  = count($intlOrgs) - 1;
        $lastProfIdx  = count($profiles) - 1;
        $lastTitleIdx = count($titlePool) - 1;
        $lastStatusIdx = count($statusPool) - 1;
        $lastYearIdx  = count($yearPool) - 1;
        $lastIndoF    = count($indoFirst) - 1;
        $lastIndoL    = count($indoLast)  - 1;
        $lastIntlF    = count($intlFirst) - 1;
        $lastIntlL    = count($intlLast)  - 1;
        $lastOutlier  = count($outlierYears) - 1;
        $lastNotes    = count($notesPool)  - 1;

        for ($i = $start; $i < $targetCount; $i++) {
            $isIntl        = mt_rand(1, 100) <= 38;
            $personalEmail = mt_rand(1, 100) <= 6;
            $noDept        = mt_rand(1, 100) <= 12;
            $hasPhone      = mt_rand(1, 100) <= 28;
            $hasNotes      = mt_rand(1, 100) <= 15;
            $isOutlierYr   = mt_rand(1, 100) <= 3;
            $noTerritory   = mt_rand(1, 100) <= 8;

            $profile = $profiles[mt_rand(0, $lastProfIdx)];
            $org     = $isIntl
                ? $intlOrgs[mt_rand(0, $lastIntlIdx)]
                : $indoOrgs[mt_rand(0, $lastIndoIdx)];

            [$first, $last] = $isIntl
                ? [$intlFirst[mt_rand(0, $lastIntlF)], $intlLast[mt_rand(0, $lastIntlL)]]
                : [$indoFirst[mt_rand(0, $lastIndoF)], $indoLast[mt_rand(0, $lastIndoL)]];

            $year   = $isOutlierYr
                ? $outlierYears[mt_rand(0, $lastOutlier)]
                : $yearPool[mt_rand(0, $lastYearIdx)];
            $status = $statusPool[mt_rand(0, $lastStatusIdx)];
            $title  = $titlePool[mt_rand(0, $lastTitleIdx)];

            // Email
            if ($personalEmail) {
                $freemail = ['gmail.com','yahoo.com','hotmail.com','outlook.com'];
                $slug = strtolower($first) . '.' . strtolower(preg_replace('/[^a-zA-Z]/', '', $last));
                $email = $slug . '@' . $freemail[mt_rand(0, 3)];
            } else {
                $slug  = strtolower($first[0]) . '.' . strtolower(preg_replace('/[^a-zA-Z]/', '', $last));
                $email = $slug . '@' . $org['domain'];
            }

            // Phone (realistic format)
            if ($hasPhone) {
                $phone = $org['country'] === 'Indonesia'
                    ? '+628' . mt_rand(10, 99) . '-' . mt_rand(1000, 9999) . '-' . mt_rand(1000, 9999)
                    : '+' . mt_rand(1, 99) . '-' . mt_rand(100, 999) . '-' . mt_rand(1000000, 9999999);
            } else {
                $phone = null;
            }

            $jobPool = $peerType === 'academic' ? $profile['academic_jobs'] : $profile['employer_jobs'];
            $lastJob = count($jobPool) - 1;

            $rows[] = [
                'title'       => $title,
                'first_name'  => $first,
                'last_name'   => $last,
                'job_title'   => $jobPool[mt_rand(0, $lastJob)],
                'department'  => $noDept ? null : ($peerType === 'academic' ? $profile['academic_department'] : $profile['employer_department']),
                'institution' => $org['institution'],
                'country'     => $org['country'],
                'territory'   => $noTerritory ? null : ($org['territory'] ?? null),
                'email'       => $email,
                'phone'       => $phone,
                'notes'       => $hasNotes ? $notesPool[mt_rand(0, $lastNotes)] : null,
                'broad'       => $profile['broad'],
                'specific'    => $profile['specific'],
                'faculty'     => $profile['faculty'],
                'year'        => $year,
                'status'      => $status,
            ];
        }

        return $rows;
    }

    private function weightedPool(array $weights): array
    {
        $pool = [];
        foreach ($weights as $item => $weight) {
            for ($i = 0; $i < $weight; $i++) {
                $pool[] = $item;
            }
        }
        return $pool;
    }

    /**
     * The "position" column is a coarse seniority tier (see
     * EmployerPositionSeeder), not a literal job title. Classify the demo
     * dataset's literal titles into that tier; anything unrecognized falls
     * back to "Other" so the literal text survives in position_other.
     */
    private static function classifyPosition(string $title): string
    {
        $t = mb_strtolower($title);

        return match (true) {
            str_contains($t, 'ceo') || str_contains($t, 'managing director') || (str_contains($t, 'president') && !str_contains($t, 'vice')) => 'CEO/President/Managing Director',
            str_contains($t, 'chief ') || preg_match('/\b(coo|cfo|cto|cio|cmo)\b/', $t) => 'COO/CFO/CTO/CIO/CMO',
            str_contains($t, 'director') || str_contains($t, 'partner') || str_contains($t, 'vice president') || preg_match('/\bvp\b/', $t) => 'Director/Partner/Vice President',
            str_contains($t, 'human resources') || str_contains($t, 'talent') || str_contains($t, 'people officer') || str_contains($t, 'hr business partner') => 'Senior Human Resources/Recruitment',
            str_contains($t, 'manager') || str_contains($t, 'head of') || str_contains($t, 'lead') => 'Manager/Executive',
            str_contains($t, 'consultant') || str_contains($t, 'advisor') => 'Consultant/Advisor',
            str_contains($t, 'coordinator') || str_contains($t, 'officer') => 'Coordinator/Officer',
            str_contains($t, 'analyst') || str_contains($t, 'specialist') || str_contains($t, 'scientist') || str_contains($t, 'engineer') => 'Analyst/Specialist',
            str_contains($t, 'assistant') || str_contains($t, 'administrator') => 'Assistant/Administrator',
            default => 'Other',
        };
    }

    /**
     * Same idea as classifyPosition() but against AcademicJobTitleSeeder's
     * tiers.
     */
    private static function classifyJobTitle(string $title): string
    {
        $t = mb_strtolower($title);

        return match (true) {
            str_contains($t, 'deputy vice-chancellor') => 'Vice-President/Deputy Vice-Chancellor',
            str_contains($t, 'vice-chancellor') => 'President/Vice-Chancellor',
            str_contains($t, 'chair professor') || str_contains($t, 'distinguished professor') || str_contains($t, 'head of department') => 'Head of Department',
            str_contains($t, 'assistant professor') => 'Assistant Professor',
            str_contains($t, 'senior lecturer') => 'Senior Lecturer',
            str_contains($t, 'lecturer') => 'Lecturer',
            str_contains($t, 'professor') => 'Professor/Associate Professor',
            str_contains($t, 'research assistant') => 'Research Assistant',
            str_contains($t, 'teaching assistant') => 'Teaching Assistant',
            str_contains($t, 'research') => 'Research Specialist',
            str_contains($t, 'librarian') => 'Librarian/Library Assistant',
            str_contains($t, 'admissions') => 'Admissions Officer',
            default => 'Other',
        };
    }
}
