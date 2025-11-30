<?php
namespace App\Controller;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Category;
use App\Form\CategoryType;
use App\Entity\Article;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\PropertySearch; 
use App\Form\PropertySearchType; 
use App\Entity\CategorySearch;
use App\Form\CategorySearchType;
use App\Entity\PriceSearch;
use App\Form\PriceSearchType;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use App\Form\ArticleType;
class IndexController extends AbstractController
{
 #[Route('/', name: 'article_list')]
public function home(Request $request, ManagerRegistry $doctrine)
{
    $propertySearch = new PropertySearch();
    $form = $this->createForm(PropertySearchType::class, $propertySearch);
    $form->handleRequest($request);

    $repo = $doctrine->getRepository(Article::class);
    $articles = $repo->findAll();

    if ($form->isSubmitted() && $form->isValid()) {
        $nom = $propertySearch->getNom();
        if ($nom) {
            $articles = $repo->findBy(['nom' => $nom]);
        }
    }

    return $this->render('article/index.html.twig', [
        'form' => $form->createView(),
        'articles' => $articles,
    ]);
}




#[Route('/art_cat', name: 'article_par_cat')]
public function articlesParCategorie(Request $request, ManagerRegistry $doctrine)
{
    $categorySearch = new CategorySearch();
    $form = $this->createForm(CategorySearchType::class, $categorySearch);
    $form->handleRequest($request);

    $articles = [];

    if ($form->isSubmitted() && $form->isValid()) {
        $category = $categorySearch->getCategory();

        if ($category) {
            $articles = $category->getArticles();
        } else {
            $articles = $doctrine->getRepository(Article::class)->findAll();
        }
    }

    return $this->render('article/articlesParCategorie.html.twig', [
        'form' => $form->createView(),
        'articles' => $articles,
    ]);
}


 #[Route('/prix', name: 'article_par_prix', methods: ['GET', 'POST'])]
    public function articlesParPrix(Request $request, \App\Repository\ArticleRepository $articleRepository): Response
    {
        $priceSearch = new PriceSearch();
        $form = $this->createForm(PriceSearchType::class, $priceSearch);
        $form->handleRequest($request);

        $articles = [];

        if ($form->isSubmitted() && $form->isValid()) {
            $min = $priceSearch->getMinPrice();
            $max = $priceSearch->getMaxPrice();

            $articles = $articleRepository->findByPriceRange($min, $max);
        }

        return $this->render('article/articlesParPrix.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles,
        ]);
    }


#[Route('/article/edit/{id}', name: 'article_edit', methods: ['GET', 'POST'])]
public function edit(Request $request, Article $article, EntityManagerInterface $em): Response
{
    $form = $this->createForm(ArticleType::class, $article);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();
        return $this->redirectToRoute('article_list');
    }

    return $this->render('article/edit.html.twig', [
        'form' => $form->createView(),
    ]);
}



#[Route('/article/save', name: 'article_save')]
public function save(EntityManagerInterface $em): Response 
{
    $article = new Article();
    $article->setNom('Article 1');
    $article->setPrix(1000);
    $em->persist($article); 
    $em->flush(); 

    return new Response('Article enregistré avec ID '.$article->getId());
}

#[Route('/article/new', name: 'new_article', methods: ['GET', 'POST'])]
public function new(Request $request, ManagerRegistry $doctrine): Response
{
    $article = new Article();
    $form = $this->createForm(ArticleType::class, $article);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em = $doctrine->getManager();
        $em->persist($article);
        $em->flush();

        return $this->redirectToRoute('article_list');
    }

    return $this->render('article/new.html.twig', [
        'form' => $form->createView(),
    ]);
}



#[Route('/article/{id}', name: 'article_show')]
public function show(Article $article): Response
{
    return $this->render('article/show.html.twig', ['article' => $article]);
}



#[Route('/article/delete/{id}', name: 'article_delete')]
public function delete(Article $article, EntityManagerInterface $em): Response
{
    $em->remove($article);
    $em->flush(); 
    return $this->redirectToRoute('article_list');
}








 #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function newCategory(Request $request, EntityManagerInterface $em): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($category);
            $em->flush();

            return $this->redirectToRoute('article_list');
        }

        return $this->render('category/newCategorie.html.twig', [
            'form' => $form->createView(),
        ]);
    }

}
