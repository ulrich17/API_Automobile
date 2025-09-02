<?php
namespace App\Controller\API;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Car;
use App\Repository\CarRepository;

/**
 * @Route("/api/cars", name="api")
 */

class CarController extends AbstractController
{
    #[Route("/api/cars", name: "create", methods: ["POST"])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $data = json_decode($request->getContent(), true);
        $car = new Car();
        $car->setImmatriculation($data['immatriculation']);
        $car->setMarque($data['marque']);
        $car->setModele($data['modele']);
        $car->setAnnee($data['annee']);
        $car->setCouleur($data['couleur']);
        $car->setEtat($data['etat']);
        $car->setDateEntree(new \DateTime($data['dateEntree']));
        $car->setDateSortie(isset($data['dateSortie']) ? new \DateTime($data['dateSortie']) : null);
        $car->setObservations($data['observations'] ?? null);   
        $em->persist($car);
        $em->flush();
        return $this->json($car, Response::HTTP_CREATED);
    }

    #[Route("/api/cars", name: "getAllCars", methods: ["GET"])]
    public function getAllCars(EntityManagerInterface $em): Response
    {
        $cars = $em->getRepository(Car::class)->findAll();
        return $this->json($cars);
    }

    #[Route("/api/cars/{immatriculation}", name: "update", methods: ["PUT"])]
    public function updateCar(string $immatriculation, Request $request, EntityManagerInterface $em): Response
    {
        $data = json_decode($request->getContent(), true);
        $car = $em->getRepository(Car::class)->find($immatriculation);
        if (!$car) {
            return new JsonResponse(['message' => 'Le véhicule n\'existe pas'], Response::HTTP_NOT_FOUND);
        }
        $car->setImmatriculation($data['immatriculation']);
        $car->setMarque($data['marque']);
        $car->setModele($data['modele']);
        $car->setAnnee($data['annee']);
        $car->setCouleur($data['couleur']);
        $car->setEtat($data['etat']);
        $car->setDateEntree(new \DateTime($data['dateEntree']));
        $car->setDateSortie(isset($data['dateSortie']) ? new \DateTime($data['dateSortie']) : null);
        $car->setObservations($data['observations'] ?? null);
        $em->persist($car);
        $em->flush();

        return $this->json($car);
    }

    #[Route("/api/cars/{immatriculation}/etat", name: "change_etat", methods: ["PATCH"])]
    public function changeEtat(string $immatriculation, Request $request, EntityManagerInterface $em): Response
    {
        $car = $em->getRepository(Car::class)->find($immatriculation);
        if (!$car) {
            return new JsonResponse(['message' => 'Le véhicule n\'existe pas'], Response::HTTP_NOT_FOUND);
        }   
        $data = json_decode($request->getContent(), true);
        $car->setEtat($data['etat']);
        $em->flush();// pour sauvegarder les modifications
        return $this->json($car);
    }

    #[Route("/api/cars/{immatriculation}", name: "delete", methods: ["DELETE"])]
    public function deleteCar(string $immatriculation, EntityManagerInterface $em): Response
    {
        $car = $em->getRepository(Car::class)->find($immatriculation);
        if (!$car) {
            return new JsonResponse(['message' => 'Le véhicule n\'existe pas'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($car); // Supprimer le véhicule dans la BDD
        $em->flush();// sauvegarder les modifications dans la BDD

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
    #[Route("/api/cars/{immatriculation}", name: "showdetails", methods: ["GET"])]
    public function showdetails(string $immatriculation, Request $request, EntityManagerInterface $em): Response
    {
        $data = json_decode($request->getContent(), true);
        $car = $em->getRepository(Car::class)->find($immatriculation);
        if (!$car) {
            return new JsonResponse(['message' => 'Le véhicule n\'existe pas'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($car);
    }
}
?>