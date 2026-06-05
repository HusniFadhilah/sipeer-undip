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
    public function run(): void
    {
        $faculties     = Faculty::all()->keyBy('code');
        $adminUser     = User::where('role', 'admin')->first();
        $broadSubjects = BroadSubject::all()->keyBy('name');

        $specificMap = [];
        foreach (SpecificSubject::with('broadSubject')->get() as $ss) {
            $specificMap[$ss->broadSubject->name][$ss->name] = $ss;
        }

        $bs = fn(string $name) => $broadSubjects[$name] ?? $broadSubjects->first();
        $ss = function (string $bName, string $sName) use ($specificMap) {
            return $specificMap[$bName][$sName]
                ?? collect($specificMap[$bName] ?? [])->first()
                ?? SpecificSubject::first();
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
            ['title'=>'Dr.','first_name'=>'Carlos','last_name'=>'Santos','job_title'=>'Associate Professor','department'=>'Sociology','institution'=>'University of São Paulo','country'=>'Brazil','territory'=>'São Paulo','email'=>'c.santos@usp.br','broad'=>'Social Sciences & Management','specific'=>'Sociology','faculty'=>'FISIP','year'=>2026,'status'=>'validated'],

            // Arts & Humanities
            ['title'=>'Prof.','first_name'=>'Nguyen','last_name'=>'Thanh','job_title'=>'Professor of Literature','department'=>'Asian Literature','institution'=>'Hanoi University','country'=>'Vietnam','territory'=>'Hanoi','email'=>'nguyen.thanh@hanu.edu.vn','broad'=>'Arts & Humanities','specific'=>'Languages & Literature','faculty'=>'FIB','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Sophie','last_name'=>'Laurent','job_title'=>'Senior Lecturer','department'=>'History','institution'=>'Sorbonne University','country'=>'France','territory'=>'Paris','email'=>'s.laurent@sorbonne-universite.fr','broad'=>'Arts & Humanities','specific'=>'History','faculty'=>'FIB','year'=>2025,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Amir','last_name'=>'Al-Rashid','job_title'=>'Professor of Philosophy','department'=>'Philosophy','institution'=>'American University of Beirut','country'=>'Lebanon','territory'=>'Beirut','email'=>'a.alrashid@aub.edu.lb','broad'=>'Arts & Humanities','specific'=>'Philosophy','faculty'=>'FIB','year'=>2026,'status'=>'validated'],

            // FPP, FPIK, SPS, SV, PSDKU
            ['title'=>'Prof.','first_name'=>'Nguyen','last_name'=>'Van Hoa','job_title'=>'Professor of Aquaculture','department'=>'Fisheries','institution'=>'Can Tho University','country'=>'Vietnam','territory'=>'Can Tho','email'=>'nvhoa@ctu.edu.vn','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPIK','year'=>2025,'status'=>'validated'],
            ['title'=>'Dr.','first_name'=>'Thomas','last_name'=>'Mueller','job_title'=>'Senior Researcher','department'=>'Animal Science','institution'=>'University of Hohenheim','country'=>'Germany','territory'=>'Stuttgart','email'=>'t.mueller@uni-hohenheim.de','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'FPP','year'=>2025,'status'=>'validated'],
            ['title'=>'Prof.','first_name'=>'Wang','last_name'=>'Fang','job_title'=>'Distinguished Professor','department'=>'Graduate School','institution'=>'Zhejiang University','country'=>'China','territory'=>'Hangzhou','email'=>'wang.fang@zju.edu.cn','broad'=>'Natural Sciences','specific'=>'Statistics','faculty'=>'SPS','year'=>2025,'status'=>'locked'],
            ['title'=>'Dr.','first_name'=>'Nurul','last_name'=>'Ain','job_title'=>'Lecturer','department'=>'Vocational Education','institution'=>'Universiti Tun Hussein Onn Malaysia','country'=>'Malaysia','territory'=>'Johor','email'=>'nurul.ain@uthm.edu.my','broad'=>'Social Sciences & Management','specific'=>'Education','faculty'=>'SV','year'=>2026,'status'=>'submitted'],
            ['title'=>'Prof.','first_name'=>'Mark','last_name'=>'Johnson','job_title'=>'Professor of Regional Studies','department'=>'Regional Development','institution'=>'University of Queensland','country'=>'Australia','territory'=>'Queensland','email'=>'m.johnson@uq.edu.au','broad'=>'Social Sciences & Management','specific'=>'Public Administration','faculty'=>'PSDKU','year'=>2026,'status'=>'validated'],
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
            ['title'=>'Mr.','first_name'=>'Bambang','last_name'=>'Triatmodjo','job_title'=>'Regional Director','department'=>'Plantation','institution'=>'PT Perkebunan Nusantara','country'=>'Indonesia','territory'=>'Semarang','email'=>'bambang.t@ptpn.co.id','broad'=>'Life Sciences & Medicine','specific'=>'Agriculture & Food Sciences','faculty'=>'PSDKU','year'=>2025,'status'=>'validated'],
        ];

        $createdBy = $adminUser?->id ?? 1;

        foreach ([$academic, $employer] as $peerType => $dataset) {
            $typeStr = $peerType === 0 ? 'academic' : 'employer';

            foreach ($dataset as $row) {
                $faculty = $faculties[$row['faculty']] ?? null;
                if (!$faculty) continue;

                $broad    = $bs($row['broad']);
                $specific = $ss($row['broad'], $row['specific']);

                if (!$broad || !$specific) continue;

                PeerRecord::create([
                    'faculty_id'         => $faculty->id,
                    'source_faculty_id'  => $faculty->id,
                    'year'               => $row['year'],
                    'peer_type'          => $typeStr,
                    'title'              => $row['title'],
                    'first_name'         => $row['first_name'],
                    'last_name'          => $row['last_name'],
                    'full_name'          => trim("{$row['title']} {$row['first_name']} {$row['last_name']}"),
                    'job_title'          => $row['job_title'],
                    'department'         => $row['department'] ?? null,
                    'institution'        => $row['institution'],
                    'country'            => $row['country'],
                    'territory'          => $row['territory'] ?? null,
                    'email'              => $row['email'] ?? null,
                    'broad_subject_id'   => $broad->id,
                    'specific_subject_id'=> $specific->id,
                    'status'             => $row['status'],
                    'notes'              => null,
                    'created_by'         => $createdBy,
                    'updated_by'         => $createdBy,
                ]);
            }
        }
    }
}
