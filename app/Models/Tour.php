<?php
declare(strict_types=1);

class Tour
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function getFeatured(int $limit = 3): array
    {
        $sql = "
            SELECT 
                t.id,
                t.tour_name,
                t.location,
                t.duration,
                t.image,
                t.description,
                t.services,
                MIN(d.price) AS price
            FROM tour t
            LEFT JOIN departure d ON d.tour_id = t.id AND d.status = 'open'
            GROUP BY t.id
            ORDER BY t.id ASC
            LIMIT :limit
        ";
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function getByCategory(int $categoryId, int $limit = 3): array
    {
        $sql = "
            SELECT 
                t.id,
                t.tour_name,
                t.location,
                t.image,
                t.description,
                MIN(d.price) AS price
            FROM tour t
            LEFT JOIN departure d ON d.tour_id = t.id AND d.status = 'open'
            WHERE t.category_id = :category_id
            GROUP BY t.id
            ORDER BY t.id ASC
            LIMIT :limit
        ";
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function search(string $query, int $limit = 12): array
    {
        $sql = "
            SELECT
                t.id,
                t.tour_name,
                t.location,
                t.duration,
                t.image,
                t.description,
                MIN(d.price) AS price
            FROM tour t
            LEFT JOIN departure d ON d.tour_id = t.id AND d.status = 'open'
            WHERE t.tour_name LIKE :tour_name
                OR t.location LIKE :location
                OR t.description LIKE :description
            GROUP BY t.id
            ORDER BY t.id ASC
            LIMIT :limit
        ";
        $statement = $this->db->prepare($sql);
        $searchTerm = '%' . $query . '%';
        $statement->bindValue(':tour_name', $searchTerm, PDO::PARAM_STR);
        $statement->bindValue(':location', $searchTerm, PDO::PARAM_STR);
        $statement->bindValue(':description', $searchTerm, PDO::PARAM_STR);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}