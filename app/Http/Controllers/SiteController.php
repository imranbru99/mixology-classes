<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Shakerlane will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'intro-cocktail-lab' => [
                'title' => 'Intro Cocktail Lab',
                'summary' => 'Foundational shaking, stirring, and balance for first-timers.',
                'body' => 'Shakerlane maps recipes to technique drills so students leave able to rebuild drinks without a cheat sheet.',
                'image' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1600&q=80',
            ],
            'advanced-spirit-track' => [
                'title' => 'Advanced Spirit Track',
                'summary' => 'Spirit-forward builds with dilution math and garnish discipline.',
                'body' => 'Advanced nights log spirit kits and tasting notes on the class job.',
                'image' => 'https://images.unsplash.com/photo-1551024709-8f23befc0f44?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-party-class' => [
                'title' => 'Private Party Class',
                'summary' => 'Birthday and celebration mixology with hosted pacing.',
                'body' => 'Private bookings lock instructor time, kit counts, and deposits on one ERP record.',
                'image' => 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-team-build' => [
                'title' => 'Corporate Team Build',
                'summary' => 'Team cocktail challenges with facilitation and invoicing.',
                'body' => 'Corporate sessions include headcount, dietary notes, and post-event invoices.',
                'image' => 'https://images.unsplash.com/photo-1551538827-9c037cb4f32a?auto=format&fit=crop&w=1600&q=80',
            ],
            'bartender-skills-intensive' => [
                'title' => 'Bartender Skills Intensive',
                'summary' => 'Speed rails, ticket pacing, and service recovery for aspiring bartenders.',
                'body' => 'Intensives track practice stations and coach notes per student seat.',
                'image' => 'https://images.unsplash.com/photo-1536935338788-846bb9981813?auto=format&fit=crop&w=1600&q=80',
            ],
            'at-home-kit-workshop' => [
                'title' => 'At-Home Kit Workshop',
                'summary' => 'Take-home kits with guided builds and shopping lists.',
                'body' => 'Kit workshops sync inventory SKUs to seat counts before class day.',
                'image' => 'https://images.unsplash.com/photo-1546171753-97d7676e4602?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
