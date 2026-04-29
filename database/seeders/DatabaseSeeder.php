<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@lumina.fr',
            'password' => Hash::make('password'),
        ]);

        $categories = collect(['Technologie', 'Design', 'Lifestyle', 'Culture', 'Voyage'])->map(
            fn($name) => Category::create(['name' => $name])
        );

        $tags = collect(['PHP', 'Laravel', 'JavaScript', 'UI/UX', 'Innovation', 'Tutorial', 'Inspiration', 'Web'])->map(
            fn($name) => Tag::create(['name' => $name])
        );

        $articles = [
            [
                'title'   => 'Pourquoi Laravel est le framework PHP ultime en 2025',
                'content' => "Laravel s'est imposé comme le framework PHP de référence grâce à son élégance et sa puissance. En 2025, il continue de dominer l'écosystème avec des fonctionnalités comme Livewire, Volt et une DX incomparable.\n\nSon système de migration, son ORM Eloquent et sa communauté active en font un choix incontournable pour tout projet web sérieux.\n\nQue vous soyez débutant ou expert, Laravel offre les outils nécessaires pour construire des applications robustes et maintenables.",
                'category' => 'Technologie',
                'tags'     => ['PHP', 'Laravel'],
            ],
            [
                'title'   => 'Les tendances design qui domineront 2025',
                'content' => "Le design en 2025 est marqué par un retour aux contrastes forts et aux couleurs saturées. Le glassmorphisme cède peu à peu la place au claymorphisme et aux dégradés vibrants.\n\nL'accessibilité n'est plus une option mais une priorité absolue, avec des ratios de contraste améliorés et des interactions clavier repensées.\n\nLes animations subtiles et les micro-interactions jouent un rôle clé pour créer des interfaces mémorables et engageantes.",
                'category' => 'Design',
                'tags'     => ['UI/UX', 'Innovation'],
            ],
            [
                'title'   => 'JavaScript en 2025 : ce que vous devez savoir',
                'content' => "L'écosystème JavaScript évolue à une vitesse folle. En 2025, les Server Components React, le nouveau compilateur Vue et le tooling Vite-based sont devenus la norme.\n\nTypeScript est désormais incontournable dans tout projet professionnel, et les bundlers comme Rolldown commencent à s'imposer face à Webpack.\n\nMaîtriser ces outils modernes est essentiel pour rester compétitif sur le marché du développement web.",
                'category' => 'Technologie',
                'tags'     => ['JavaScript', 'Web'],
            ],
        ];

        foreach ($articles as $data) {
            $cat   = $categories->firstWhere('name', $data['category']);
            $title = $data['title'];
            $slug  = Str::slug($title);

            $post = Post::create([
                'title'       => $title,
                'slug'        => $slug,
                'content'     => $data['content'],
                'category_id' => $cat?->id,
            ]);

            $tagIds = $tags->whereIn('name', $data['tags'])->pluck('id');
            $post->tags()->sync($tagIds);
        }
    }
}