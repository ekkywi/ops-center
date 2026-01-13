<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DockerStack;

class DockergenController extends Controller
{
    public function dockergenForm()
    {
        // 1. Ambil semua data stack urut abjad
        $stacks = DockerStack::orderBy('label', 'asc')->get();

        // 2. Format data agar mudah dibaca oleh JavaScript (Image Library)
        // Kita ubah Collection Laravel menjadi Array Key-Value
        $imageLibrary = $stacks->mapWithKeys(function ($item) {
            return [
                $item->value => [
                    'image'       => $item->image,       // bitnami/mysql
                    'tags'        => $item->tags,        // ['8.0', 'latest']
                    'defaultPort' => $item->default_port, // 3306
                    'envKeys'     => $item->env_keys,    // ['MYSQL_ROOT_PASSWORD', ...] <--- INI TAMBAHAN PENTING
                ]
            ];
        });

        // 3. Kirim ke View
        return view('pages.dockergen.index', [
            'stacks' => $stacks,             // Untuk Dropdown HTML
            'imageLibrary' => $imageLibrary  // Untuk Logic JavaScript
        ]);
    }

    public function dockergenProcess(Request $request)
    {
        $request->validate([
            'project_name' => 'required|string|regex:/^[a-z0-9-]+$/',
            'environment'  => 'required|in:testing,staging,prod',
            'services'     => 'required|array|min:1',
            'services.*.name'  => 'required|string',
            'services.*.image' => 'required|string',
            'services.*.port_host' => 'nullable|numeric',
            'services.*.port_container' => 'nullable|numeric',
        ]);

        $folderName = "/opt/docker/{$request->project_name}-{$request->environment}";

        $yaml = "version: '3.8'\n\nservices:\n";

        foreach ($request->services as $service) {
            $svcName = $service['name'];
            $image   = $service['image'];

            $yaml .= "  {$svcName}:\n";
            $yaml .= "    container_name: {$request->project_name}-{$svcName}\n";
            $yaml .= "    image: {$image}\n";
            $yaml .= "    restart: always\n";

            if (!empty($service['port_host']) && !empty($service['port_container'])) {
                $yaml .= "    ports:\n";
                $yaml .= "      - \"{$service['port_host']}:{$service['port_container']}\"\n";
            }

            $yaml .= "    environment:\n";
            $yaml .= "      - APP_ENV={$request->environment}\n";

            if (str_contains($image, 'mysql')) {
                $yaml .= "      - MYSQL_ROOT_PASSWORD=change_me\n";
            } elseif (str_contains($image, 'postgres')) {
                $yaml .= "      - POSTGRES_PASSWORD=change_me\n";
            } elseif (str_contains($image, 'redis')) {
            }

            $yaml .= "    networks:\n";
            $yaml .= "      - app_network\n\n";
        }

        $yaml .= "networks:\n  app_network:\n    driver: bridge";

        $bashCommand = "
# 1. Buat Folder Project
mkdir -p $folderName

# 2. Masuk Folder
cd $folderName

# 3. Buat File Compose
nano docker-compose.yml
# (Paste YAML, Save: Ctrl+X, Y, Enter)

# 4. Jalankan Semua Service
docker compose up -d
";

        return redirect()->route('dockergen.form')
            ->with('result_yaml', $yaml)
            ->with('result_bash', $bashCommand)
            ->with('success', count($request->services) . ' Services berhasil digenerate!')
            ->withInput();
    }
}
