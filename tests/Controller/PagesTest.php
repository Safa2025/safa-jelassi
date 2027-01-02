<?php

namespace App\Tests\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PagesTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $tool = new SchemaTool($em);
        $metadata = $em->getMetadataFactory()->getAllMetadata();
        $tool->dropSchema($metadata);
        $tool->createSchema($metadata);
    }

    /** @dataProvider pages */
    public function testPageResponds(string $url): void
    {
        $this->client->request('GET', $url);

        self::assertResponseIsSuccessful();
    }

    public static function pages(): iterable
    {
        yield 'home' => ['/home'];
        yield 'authors' => ['/author/list'];
        yield 'new author' => ['/author/new'];
        yield 'author search' => ['/author/search?min=0&max=10'];
        yield 'books' => ['/book/list'];
        yield 'new book' => ['/book/new'];
    }

    public function testCleanupRemovesAuthorsWithoutBooks(): void
    {
        $this->client->followRedirects();
        $this->client->request('GET', '/author/add-static');
        $this->client->request('GET', '/author/cleanup');

        self::assertSelectorTextNotContains('body', 'Albert Camus');
    }

    public function testStaticAuthorIsListed(): void
    {
        $this->client->followRedirects();
        $this->client->request('GET', '/author/add-static');

        self::assertSelectorTextContains('body', 'Albert Camus');
    }
}
