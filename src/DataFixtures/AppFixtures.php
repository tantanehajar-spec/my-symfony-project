<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Create categories
        $electronics = new Category();
        $electronics->setName('Electronics');
        $manager->persist($electronics);

        $fashion = new Category();
        $fashion->setName('Fashion');
        $manager->persist($fashion);

        $homeGarden = new Category();
        $homeGarden->setName('Home & Garden');
        $manager->persist($homeGarden);

        $sports = new Category();
        $sports->setName('Sports & Fitness');
        $manager->persist($sports);

        // Create products
        $p1 = new Product();
        $p1->setName('Wireless Headphones');
        $p1->setPrice(79.99);
        $p1->setDescription('High quality wireless headphones with noise cancellation.');
        $p1->setCategory($electronics);
        $manager->persist($p1);

        $p2 = new Product();
        $p2->setName('Bluetooth Speaker');
        $p2->setPrice(59.99);
        $p2->setDescription('Portable bluetooth speaker with 12 hours battery life.');
        $p2->setCategory($electronics);
        $manager->persist($p2);

        $p3 = new Product();
        $p3->setName('Wireless Mouse');
        $p3->setPrice(29.99);
        $p3->setDescription('Ergonomic wireless mouse with long battery life.');
        $p3->setCategory($electronics);
        $manager->persist($p3);

        $p4 = new Product();
        $p4->setName('Classic Leather Jacket');
        $p4->setPrice(149.99);
        $p4->setDescription('Premium leather jacket for all seasons.');
        $p4->setCategory($fashion);
        $manager->persist($p4);

        $p5 = new Product();
        $p5->setName('Running Sneakers');
        $p5->setPrice(89.99);
        $p5->setDescription('Lightweight sneakers perfect for running and daily use.');
        $p5->setCategory($fashion);
        $manager->persist($p5);

        $p6 = new Product();
        $p6->setName('Smart Plant Sensor');
        $p6->setPrice(34.99);
        $p6->setDescription('Monitor your plants humidity and light levels.');
        $p6->setCategory($homeGarden);
        $manager->persist($p6);

        $p7 = new Product();
        $p7->setName('Yoga Mat Premium');
        $p7->setPrice(29.99);
        $p7->setDescription('Non-slip yoga mat with carrying strap.');
        $p7->setCategory($sports);
        $manager->persist($p7);

        $p8 = new Product();
        $p8->setName('Dumbbells Set');
        $p8->setPrice(49.99);
        $p8->setDescription('Adjustable dumbbells set for home workouts.');
        $p8->setCategory($sports);
        $manager->persist($p8);

        $manager->flush();
    }
}
