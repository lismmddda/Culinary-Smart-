<?php

require_once 'vendor/autoload.php';

try {
    $dsn = 'mongodb+srv://alejandro908:polo90812@cluster0.hi5jkhs.mongodb.net/culinarysmart?retryWrites=true&w=majority&appName=Cluster0';
    
    $client = new MongoDB\Client($dsn);
    $db = $client->culinarysmart;
    
    // Probar la conexión
    $result = $db->command(['ping' => 1]);
    echo "✅ Conexión exitosa a MongoDB Atlas!\n";
    
    // Listar colecciones existentes
    $collections = $db->listCollections();
    echo "📋 Colecciones en la base de datos:\n";
    
    $collectionCount = 0;
    foreach ($collections as $collection) {
        echo "   - " . $collection->getName() . "\n";
        $collectionCount++;
    }
    
    if ($collectionCount === 0) {
        echo "   (No hay colecciones aún - esto es normal para una base de datos nueva)\n";
    }
    
    echo "\n🎉 MongoDB Atlas está configurado correctamente!\n";
    
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "\n";
    echo "🔧 Verifica que:\n";
    echo "   - La cadena de conexión sea correcta\n";
    echo "   - Las credenciales sean válidas\n";
    echo "   - Tu IP esté en la lista blanca de MongoDB Atlas\n";
}

?>
