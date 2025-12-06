<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PHPSocketIO\SocketIO;
use Workerman\Worker;

class SocketIOServer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'socketio:start {--host=127.0.0.1} {--port=2021}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Levanta el servidor de Socket IO';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $host = $this->option('host');
        $port = $this->option('port');
        $io = new SocketIO($port);

        // Evento de conexión
        $io->on('connection', function($socket) use($io) {

            // Mensaje que muestra al conectarse un cliente al socket
            $this->info('Nuevo Cliente configurado');

            // Evento de socket (mensaje)
            $socket->on('message', function($message) use($io) {
                $io->emit('new_message', $message);
            });

            // Evento de socket (change position)
            $socket->on('change_driver_position', function($data) use($io, $socket) {
                $position = [
                    'id_socket' => $socket->id,
                    'id' => $data['id'] ?? null,
                    'lat' => $data['lat'] ?? null,
                    'lng' => $data['lng'] ?? null
                ];

                $io->emit('new_driver_position', $position);
                echo "Nueva posición" . json_encode($position);
            });

            // Evento de desconexión
            $socket->on('disconnect', function() use($io, $socket) {
                $data = [
                    'id_socket' => $socket->id
                ];
                $io->emit('driver_disconnected', $data);
                echo "Cliente desconectado";
            });
        });

        Worker::runAll();
    }
}
