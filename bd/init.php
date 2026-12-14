<?php

declare(strict_types=1);

$databasePath = __DIR__ . DIRECTORY_SEPARATOR . 'taxeb.sqlite';
$sqlFiles = ['tables.sql', 'donnees.sql'];

try {
	$database = new PDO('sqlite:' . $databasePath);
	$database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	foreach ($sqlFiles as $sqlFile) {
		$sqlPath = __DIR__ . DIRECTORY_SEPARATOR . $sqlFile;

		if (is_file($sqlPath) === false) {
			throw new RuntimeException('Fichier SQL introuvable : ' . $sqlPath);
		}

		$sql = file_get_contents($sqlPath);
		if ($sql === false) {
			throw new RuntimeException('Impossible de lire le fichier : ' . $sqlPath);
		}

		if (trim($sql) !== '') {
			$database->exec($sql);
		}
	}

	echo 'Base taxeb.sqlite initialisée.' . PHP_EOL;
} catch (Throwable $exception) {
	fwrite(STDERR, 'Erreur lors de l’initialisation : ' . $exception->getMessage() . PHP_EOL);
	exit(1);
}
