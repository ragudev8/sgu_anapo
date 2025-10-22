<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CategoriaReglamento;
use App\Models\Reglamento;
use App\Models\ArticuloReglamento;

class ReglamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear categorías de reglamentos
        $categorias = [
            [
                'nombre' => 'Reglamento Académico',
                'descripcion' => 'Normas y procedimientos académicos de la institución',
                'icono' => 'fas fa-graduation-cap',
                'color' => 'primary',
                'orden' => 1
            ],
            [
                'nombre' => 'Reglamento Disciplinario',
                'descripcion' => 'Normas de conducta y procedimientos disciplinarios',
                'icono' => 'fas fa-balance-scale',
                'color' => 'danger',
                'orden' => 2
            ],
            [
                'nombre' => 'Reglamento de Convivencia',
                'descripcion' => 'Normas de convivencia y relaciones interpersonales',
                'icono' => 'fas fa-handshake',
                'color' => 'success',
                'orden' => 3
            ],
            [
                'nombre' => 'Reglamento Operativo',
                'descripcion' => 'Procedimientos operativos y de funcionamiento',
                'icono' => 'fas fa-cogs',
                'color' => 'warning',
                'orden' => 4
            ],
            [
                'nombre' => 'Código de Ética',
                'descripcion' => 'Principios éticos y valores institucionales',
                'icono' => 'fas fa-heart',
                'color' => 'info',
                'orden' => 5
            ]
        ];

        foreach ($categorias as $categoriaData) {
            $categoria = CategoriaReglamento::create($categoriaData);

            // Crear reglamentos para cada categoría
            $this->createReglamentosParaCategoria($categoria);
        }

        $this->command->info('✅ Seeder de reglamentos ejecutado exitosamente');
        $this->command->info('📋 Datos creados:');
        $this->command->info('   - Categorías: ' . CategoriaReglamento::count());
        $this->command->info('   - Reglamentos: ' . Reglamento::count());
        $this->command->info('   - Artículos: ' . ArticuloReglamento::count());
    }

    private function createReglamentosParaCategoria($categoria)
    {
        switch ($categoria->nombre) {
            case 'Reglamento Académico':
                $this->createReglamentoAcademico($categoria);
                break;
            case 'Reglamento Disciplinario':
                $this->createReglamentoDisciplinario($categoria);
                break;
            case 'Reglamento de Convivencia':
                $this->createReglamentoConvivencia($categoria);
                break;
            case 'Reglamento Operativo':
                $this->createReglamentoOperativo($categoria);
                break;
            case 'Código de Ética':
                $this->createCodigoEtica($categoria);
                break;
        }
    }

    private function createReglamentoAcademico($categoria)
    {
        $reglamento = Reglamento::create([
            'categoria_id' => $categoria->id,
            'titulo' => 'Reglamento Académico de la Academia Nacional de Policía',
            'codigo' => 'REG-001',
            'resumen' => 'Este reglamento establece las normas académicas que rigen la formación policial en ANAPO.',
            'contenido' => 'El presente reglamento tiene por objeto establecer las normas que rigen el desarrollo académico en la Academia Nacional de Policía de Honduras.',
            'fecha_publicacion' => '2024-01-15',
            'fecha_vigencia' => '2024-02-01',
            'version' => '2.1',
            'estado' => 'Publicado',
            'tags' => 'académico, formación, educación, evaluación, calificaciones',
            'destacado' => true
        ]);

        $this->createArticulos($reglamento, [
            ['Art. 1', 'Objeto y Ámbito', 'El presente reglamento tiene por objeto regular el sistema académico de la Academia Nacional de Policía de Honduras, estableciendo los procedimientos y normas que rigen la formación policial.'],
            ['Art. 2', 'Admisión', 'Los aspirantes a cadetes deberán cumplir con los requisitos establecidos en la convocatoria pública y superar las pruebas de selección correspondientes.'],
            ['Art. 3', 'Evaluación Académica', 'La evaluación del rendimiento académico se realizará mediante un sistema continuo que incluye evaluaciones parciales, exámenes finales y trabajos prácticos.'],
            ['Art. 4', 'Escala de Calificaciones', 'Las calificaciones se otorgarán en una escala de 0 a 100 puntos, siendo 70 la nota mínima aprobatoria.'],
            ['Art. 5', 'Promoción de Nivel', 'Los cadetes serán promovidos al siguiente nivel académico cuando hayan aprobado todas las asignaturas del nivel cursado con un promedio mínimo de 75 puntos.']
        ]);
    }

    private function createReglamentoDisciplinario($categoria)
    {
        $reglamento = Reglamento::create([
            'categoria_id' => $categoria->id,
            'titulo' => 'Reglamento Disciplinario y de Faltas',
            'codigo' => 'REG-002',
            'resumen' => 'Normas disciplinarias que rigen la conducta de los cadetes y el personal de ANAPO.',
            'contenido' => 'Este reglamento establece las normas de conducta, los procedimientos disciplinarios y las sanciones aplicables.',
            'fecha_publicacion' => '2024-01-20',
            'fecha_vigencia' => '2024-02-01',
            'version' => '1.5',
            'estado' => 'Publicado',
            'tags' => 'disciplina, faltas, sanciones, conducta, procedimiento',
            'destacado' => true
        ]);

        $this->createArticulos($reglamento, [
            ['Art. 1', 'Principios Disciplinarios', 'La disciplina en ANAPO se fundamenta en el respeto, la responsabilidad, la integridad y el cumplimiento del deber.'],
            ['Art. 2', 'Faltas Leves', 'Se consideran faltas leves: llegadas tardías, presentación personal inadecuada, incumplimiento menor de órdenes.'],
            ['Art. 3', 'Faltas Graves', 'Son faltas graves: desobediencia, falta de respeto a superiores, daño al patrimonio institucional.'],
            ['Art. 4', 'Procedimiento Sancionador', 'Todo procedimiento disciplinario garantizará el derecho a la defensa y al debido proceso.'],
            ['Art. 5', 'Sanciones', 'Las sanciones van desde amonestación verbal hasta separación de la institución, según la gravedad de la falta.']
        ]);
    }

    private function createReglamentoConvivencia($categoria)
    {
        $reglamento = Reglamento::create([
            'categoria_id' => $categoria->id,
            'titulo' => 'Reglamento de Convivencia Institucional',
            'codigo' => 'REG-003',
            'resumen' => 'Normas que regulan la convivencia armónica entre todos los miembros de la comunidad educativa.',
            'contenido' => 'Este reglamento promueve una convivencia basada en el respeto mutuo y la tolerancia.',
            'fecha_publicacion' => '2024-02-01',
            'version' => '1.0',
            'estado' => 'Publicado',
            'tags' => 'convivencia, respeto, tolerancia, comunidad, armonía',
            'destacado' => false
        ]);

        $this->createArticulos($reglamento, [
            ['Art. 1', 'Principios de Convivencia', 'La convivencia se basa en el respeto mutuo, la tolerancia y la solidaridad entre todos los miembros.'],
            ['Art. 2', 'Derechos y Deberes', 'Todos los miembros tienen derecho al respeto y el deber de respetar a los demás.'],
            ['Art. 3', 'Resolución de Conflictos', 'Los conflictos se resolverán mediante el diálogo, la mediación y el entendimiento mutuo.']
        ]);
    }

    private function createReglamentoOperativo($categoria)
    {
        $reglamento = Reglamento::create([
            'categoria_id' => $categoria->id,
            'titulo' => 'Reglamento Operativo y de Funcionamiento',
            'codigo' => 'REG-004',
            'resumen' => 'Procedimientos operativos para el funcionamiento diario de la institución.',
            'contenido' => 'Establece los procedimientos para el correcto funcionamiento de todas las áreas institucionales.',
            'fecha_publicacion' => '2024-02-10',
            'version' => '1.2',
            'estado' => 'Publicado',
            'tags' => 'operativo, procedimientos, funcionamiento, organización',
            'destacado' => false
        ]);

        $this->createArticulos($reglamento, [
            ['Art. 1', 'Horarios Institucionales', 'Los horarios de funcionamiento institucional serán establecidos por la Dirección Académica.'],
            ['Art. 2', 'Uso de Instalaciones', 'Las instalaciones institucionales deberán ser utilizadas conforme a su destinación específica.'],
            ['Art. 3', 'Procedimientos Administrativos', 'Todos los trámites administrativos seguirán los procedimientos establecidos en este reglamento.']
        ]);
    }

    private function createCodigoEtica($categoria)
    {
        $reglamento = Reglamento::create([
            'categoria_id' => $categoria->id,
            'titulo' => 'Código de Ética y Valores Institucionales',
            'codigo' => 'COD-001',
            'resumen' => 'Principios éticos y valores que guían el comportamiento de toda la comunidad educativa.',
            'contenido' => 'Este código establece los principios éticos fundamentales que deben observar todos los miembros.',
            'fecha_publicacion' => '2024-01-01',
            'version' => '3.0',
            'estado' => 'Publicado',
            'tags' => 'ética, valores, integridad, honestidad, servicio',
            'destacado' => true
        ]);

        $this->createArticulos($reglamento, [
            ['Art. 1', 'Valores Fundamentales', 'Los valores institucionales son: integridad, honestidad, responsabilidad, respeto y servicio.'],
            ['Art. 2', 'Integridad', 'Actuar con coherencia entre los principios que se profesan y la conducta que se observa.'],
            ['Art. 3', 'Honestidad', 'Ser transparentes en todas nuestras acciones y decisiones.'],
            ['Art. 4', 'Responsabilidad', 'Asumir las consecuencias de nuestros actos y cumplir con nuestras obligaciones.'],
            ['Art. 5', 'Servicio', 'Trabajar con vocación de servicio hacia la comunidad y el país.']
        ]);
    }

    private function createArticulos($reglamento, $articulos)
    {
        foreach ($articulos as $index => $articuloData) {
            ArticuloReglamento::create([
                'reglamento_id' => $reglamento->id,
                'numero_articulo' => $articuloData[0],
                'titulo' => $articuloData[1],
                'contenido' => $articuloData[2],
                'orden' => $index + 1
            ]);
        }
    }
}