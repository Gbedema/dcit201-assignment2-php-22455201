<?php
// Name:Nyammah Ronald| Student ID:22455201| Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
