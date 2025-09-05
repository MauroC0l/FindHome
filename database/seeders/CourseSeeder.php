<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        $corsi_architettura = [
            ['name' => 'Design del prodotto industriale', 'codice_classe' => 'L-4', 'anni' => '3'],
            ['name' => 'Architettura', 'codice_classe' => 'LM-4', 'anni' => '5']
        ];

        $corsi_economia_management = [
            ['name' => 'Economia', 'codice_classe' => 'L-18/L-33', 'anni' => '3'],
            ['name' => 'Economia e management per la creazione di valore', 'codice_classe' => 'LM-77', 'anni' => '2'],
            ['name' => 'Green Economy and Sustainable Transitions', 'codice_classe' => 'LM-56', 'anni' => '2'],
            ['name' => 'Small Business Management in International Markets', 'codice_classe' => 'LM-77', 'anni' => '2'],
        ];

        $corsi_fisica_scienze_terra = [
            ['name' => 'Fisica', 'codice_classe' => 'L-30', 'anni' => '3'],
            ['name' => 'Scienze geologiche', 'codice_classe' => 'L-34', 'anni' => '3'],
            ['name' => 'Physics', 'codice_classe' => 'LM-17', 'anni' => '2'],
            ['name' => 'Scienze geologiche, georisorse e territorio', 'codice_classe' => 'LM-74', 'anni' => '2'],
        ];

        $corsi_giurisprudenza = [
            ['name' => 'Scienze Giuridiche della Sicurezza e della Prevenzione', 'codice_classe' => 'L-14', 'anni' => '3'],
            ['name' => 'Operatore dei servizi giuridici', 'codice_classe' => 'L-14', 'anni' => '3'],
            ['name' => 'Giurisprudenza', 'codice_classe' => 'LMG/01', 'anni' => '5'],
        ];

        $corsi_ing = [
            ['name' => 'Ingegneria civile e ambientale', 'codice_classe' => 'L-7', 'anni' => '3'],
            ['name' => 'Ingegneria elettronica e informatica', 'codice_classe' => 'L-8', 'anni' => '3'],
            ['name' => 'Ingegneria meccanica', 'codice_classe' => 'L-9', 'anni' => '3'],
            ['name' => 'Tecnologie per l\'industria digitale', 'codice_classe' => 'L-P03', 'anni' => '3'],
            ['name' => 'Electronic Engineering for Intelligent Vehicles', 'codice_classe' => 'LM-29', 'anni' => '2'],
            ['name' => 'Advanced automotive engineering', 'codice_classe' => 'LM-33', 'anni' => '2'],
            ['name' => 'Ingegneria civile', 'codice_classe' => 'LM-23', 'anni' => '2'],
            ['name' => 'Ingegneria elettronica per l\'ICT', 'codice_classe' => 'LM-29', 'anni' => '2'],
            ['name' => 'Ingegneria informatica e dell\'automazione', 'codice_classe' => 'LM-32', 'anni' => '2'],
            ['name' => 'Ingegneria meccanica', 'codice_classe' => 'LM-33', 'anni' => '2'],
            ['name' => 'Electric Vehicle Engineering', 'codice_classe' => 'LM-28', 'anni' => '2'],
        ];

        $corsi_matematica_informatica = [
            ['name' => 'Informatica', 'codice_classe' => 'L-31', 'anni' => '3'],
            ['name' => 'Matematica', 'codice_classe' => 'L-35', 'anni' => '3'],
            ['name' => 'Matematica - magistrale', 'codice_classe' => 'LM-40', 'anni' => '2'],
            ['name' => 'Intelligenza Artificiale, Data Science e Big Data', 'codice_classe' => 'LM-18/LM-32', 'anni' => '2'],
        ];


        $corsi_studi_umanistici = [
            ['name' => 'Lettere, arti e archeologia', 'codice_classe' => 'L-10', 'anni' => '3'],
            ['name' => 'Lingue e letterature moderne', 'codice_classe' => 'L-11', 'anni' => '3'],
            ['name' => 'Scienze filosofiche', 'codice_classe' => 'L-5', 'anni' => '3'],
            ['name' => 'Manager degli itinerari culturali', 'codice_classe' => 'L-15', 'anni' => '3'],
            ['name' => 'Filosofia e società contemporanea', 'codice_classe' => 'L-5', 'anni' => '3'],
            ['name' => 'Scienze dell\'educazione', 'codice_classe' => 'L-19', 'anni' => '3'],
            ['name' => 'Scienze e tecnologie della comunicazione', 'codice_classe' => 'L-20', 'anni' => '3'],
            ['name' => 'Culture e tradizioni del Medio Evo e del Rinascimento', 'codice_classe' => 'L-14', 'anni' => '2'],
            ['name' => 'Filologie e Letterature medievali e moderne', 'codice_classe' => 'LM-14', 'anni' => '2'],
            ['name' => 'Lingue e letterature straniere', 'codice_classe' => 'LM-37', 'anni' => '2'],
            ['name' => 'Filosofia', 'codice_classe' => 'LM-78', 'anni' => '2'],
            ['name' => 'Formazione, comunicazione e cittadinanza digitale', 'codice_classe' => 'LM-93', 'anni' => '2'],
            ['name' => 'Quaternario, Preistoria e Archeologia', 'codice_classe' => 'LM-2', 'anni' => '2'],
        ];


        $corsi_medicina_farmacia_prevenzione = [
            ['name' => 'Biotecnologie', 'codice_classe' => 'L-2', 'anni' => '3'],
            ['name' => 'Biotecnologie mediche', 'codice_classe' => 'L-2', 'anni' => '3'],
            ['name' => 'Chimica', 'codice_classe' => 'L-27', 'anni' => '3'],
            ['name' => 'Dietistica', 'codice_classe' => 'L/SNT3', 'anni' => '3'],
            ['name' => 'Fisioterapia', 'codice_classe' => 'L/SNT2', 'anni' => '3'],
            ['name' => 'Igiene dentale', 'codice_classe' => 'L/SNT3', 'anni' => '3'],
            ['name' => 'Infermieristica', 'codice_classe' => 'L/SNT1', 'anni' => '3'],
            ['name' => 'Logopedia', 'codice_classe' => 'L/SNT2', 'anni' => '3'],
            ['name' => 'Ortottica e assistenza oftalmologica', 'codice_classe' => 'L/SNT2', 'anni' => '3'],
            ['name' => 'Ostetricia', 'codice_classe' => 'L/SNT1', 'anni' => '3'],
            ['name' => 'Scienze biologiche', 'codice_classe' => 'L-13', 'anni' => '3'],
            ['name' => 'Scienze e politiche per l\'ambiente', 'codice_classe' => 'L-32', 'anni' => '3'],
            ['name' => 'Scienze motorie', 'codice_classe' => 'L-22', 'anni' => '3'],
            ['name' => 'Tecnica della riabilitazione psichiatrica', 'codice_classe' => 'L/SNT2', 'anni' => '3'],
            ['name' => 'Tecniche di laboratorio biomedico', 'codice_classe' => 'L/SNT3', 'anni' => '3'],
            ['name' => 'Tecniche di radiologia medica, per immagini e radioterapia', 'codice_classe' => 'L/SNT3', 'anni' => '3'],
            ['name' => 'Tecnologie agrarie e gestione sostenibile degli agroecosistemi', 'codice_classe' => 'L-25', 'anni' => '3'],
            ['name' => 'Chimica e tecnologia farmaceutiche', 'codice_classe' => 'LM-13', 'anni' => '5'],
            ['name' => 'Farmacia', 'codice_classe' => 'LM-13', 'anni' => '5'],
            ['name' => 'Medicina e chirurgia', 'codice_classe' => 'LM-41', 'anni' => '6'],
            ['name' => 'Odontoiatria e protesi dentaria', 'codice_classe' => 'LM-46', 'anni' => '6'],
            ['name' => 'Biotecnologie agrarie per la filiera agro-alimentare', 'codice_classe' => 'LM-7', 'anni' => '2'],
            ['name' => 'Biotecnologie industriali dei biofarmaci, cosmetici e nutraceutici', 'codice_classe' => 'LM-8', 'anni' => '2'],
            ['name' => 'Biotecnologie per la medicina traslazionale', 'codice_classe' => 'LM-9', 'anni' => '2'],
            ['name' => 'Biologia molecolare, genomica e biodiversità', 'codice_classe' => 'LM-6', 'anni' => '2'],
            ['name' => 'Scienze chimiche', 'codice_classe' => 'LM-54', 'anni' => '2'],
            ['name' => 'Scienze delle professioni sanitarie tecniche diagnostiche', 'codice_classe' => 'LM/SNT3', 'anni' => '2'],
            ['name' => 'Scienze infermieristiche e ostetriche', 'codice_classe' => 'LM/SNT1', 'anni' => '2'],
            ['name' => 'Scienze e tecniche dell\'attività motoria preventiva e adattata', 'codice_classe' => 'LM-67', 'anni' => '2'],
            ['name' => 'Scienze riabilitative delle professioni sanitarie', 'codice_classe' => 'LM-60', 'anni' => '2'],
            ['name' => 'Metodologie e innovazione didattica per le biogeoscienze e per la chimica', 'codice_classe' => 'LM-60', 'anni' => '2'],
            ['name' => 'Food safety and food risk management', 'codice_classe' => 'LM-70', 'anni' => '2'],
        ];

        foreach ($corsi_architettura as $corso) {
            Course::create([
                'name' => $corso['name'],
                'codice_classe' => $corso['codice_classe'],
                'anni' => $corso['anni'],
                'department_id' => 1
            ]);
        }

        foreach ($corsi_economia_management as $corso) {
            Course::create([
                'name' => $corso['name'],
                'codice_classe' => $corso['codice_classe'],
                'anni' => $corso['anni'],
                'department_id' => 2
            ]);
        }

        foreach ($corsi_fisica_scienze_terra as $corso) {
            Course::create([
                'name' => $corso['name'],
                'codice_classe' => $corso['codice_classe'],
                'anni' => $corso['anni'],
                'department_id' => 3
            ]);
        }

        foreach ($corsi_giurisprudenza as $corso) {
            Course::create([
                'name' => $corso['name'],
                'codice_classe' => $corso['codice_classe'],
                'anni' => $corso['anni'],
                'department_id' => 4
            ]);
        }

        foreach ($corsi_ing as $corso) {
            Course::create([
                'name' => $corso['name'],
                'codice_classe' => $corso['codice_classe'],
                'anni' => $corso['anni'],
                'department_id' => 5
            ]);
        }

        foreach ($corsi_matematica_informatica as $corso) {
            Course::create([
                'name' => $corso['name'],
                'codice_classe' => $corso['codice_classe'],
                'anni' => $corso['anni'],
                'department_id' => 6
            ]);
        }

        foreach ($corsi_studi_umanistici as $corso) {
            Course::create([
                'name' => $corso['name'],
                'codice_classe' => $corso['codice_classe'],
                'anni' => $corso['anni'],
                'department_id' => 7
            ]);
        }

        foreach ($corsi_medicina_farmacia_prevenzione as $corso) {
            Course::create([
                'name' => $corso['name'],
                'codice_classe' => $corso['codice_classe'],
                'anni' => $corso['anni'],
                'department_id' => 8
            ]);
        }

    }
}
