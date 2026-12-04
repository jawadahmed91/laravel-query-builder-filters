<?php

declare(strict_types=1);

namespace LaravelExamples\QueryBuilderFilters\Tests;

use LaravelExamples\QueryBuilderFilters\ProjectSearch;
use Illuminate\Database\ConnectionInterface;
use PHPUnit\Framework\TestCase;

final class ProjectSearchTest extends TestCase
{
    private \Illuminate\Database\Connection $db;

    protected function setUp(): void
    {
        $manager = new \Illuminate\Database\Capsule\Manager();
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->db = $manager->getConnection();
        $this->db->getPdo()->exec("CREATE TABLE projects (id INTEGER PRIMARY KEY, workspace_id INTEGER NOT NULL, status TEXT NOT NULL, name TEXT NOT NULL)");
    }

    public function test_applies_status_filter_inside_the_workspace(): void
    {
        $this->db->table('projects')->insert([
            ['workspace_id' => 1, 'status' => 'open', 'name' => 'Alpha'],
            ['workspace_id' => 1, 'status' => 'closed', 'name' => 'Beta'],
            ['workspace_id' => 2, 'status' => 'open', 'name' => 'Other'],
        ]);
        $search = new ProjectSearch($this->db);
        self::assertSame(['Alpha', 'Beta'], $search->search(1));
        self::assertSame(['Alpha'], $search->search(1, 'open'));
    }
}
