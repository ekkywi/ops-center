<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PipelinegenController extends Controller
{
    public function pipelinegenForm()
    {
        return view('pages.pipelinegen.index');
    }

    public function generateProcess(Request $request)
    {
        // Validasi Input
        $request->validate([
            'deploy_mode' => 'required|in:single,multi',
            'service'     => 'required|string',
            'ssh_user'    => 'required|string',
            'strategy'    => 'required|in:soft,hard',
        ]);

        $mode = $request->deploy_mode;
        $service = $request->service;
        $user = $request->ssh_user;
        $sshKey = "\${{ secrets.SERVER_SSH_KEY }}";

        // Helper: Support secrets.XXX atau IP biasa
        $formatIp = function ($ip) {
            return str_starts_with($ip, 'secrets.') ? "\${{ $ip }}" : $ip;
        };

        // Tentukan Command Strategy
        if ($request->strategy === 'hard') {
            $cmdStrategy = "docker compose down\n            docker compose up -d\n            echo \"✅ Hard Update (Recreated)\"";
        } else {
            $cmdStrategy = "docker compose restart\n            echo \"♻️ Soft Update (Restarted)\"";
        }

        $yaml = "";

        // LOGIC A: SINGLE DEPLOY
        if ($mode === 'single') {
            $request->validate([
                'env_single' => 'required',
                'ip_single' => 'required',
                'port_single' => 'required'
            ]);

            $envKey = $request->env_single;
            $envName = ucfirst($envKey);
            $branch = match ($envKey) {
                'prod' => 'main',
                'staging' => 'staging',
                default => 'testing'
            };
            $host = $formatIp($request->ip_single);
            $folder = "/opt/docker/{$service}-{$envKey}";

            $yaml = "name: Deploy $service ($envName)
run-name: Deploy $envName ($host) 🚀

on:
  push:
    branches: ['$branch']

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - name: Checkout Code
        uses: actions/checkout@v3
      - name: Copy Files
        uses: appleboy/scp-action@master
        with:
          host: $host
          username: $user
          key: $sshKey
          source: \".\"
          target: \"$folder/\"
      - name: Update Container
        uses: appleboy/ssh-action@master
        with:
          host: $host
          username: $user
          key: $sshKey
          script: |
            cd $folder
            $cmdStrategy";
        }

        // LOGIC B: MULTI DEPLOY
        else {
            $request->validate([
                'multi_envs' => 'required|array|min:1',
            ], ['multi_envs.required' => 'Pilih minimal satu environment.']);

            $selectedEnvs = $request->multi_envs;
            $branches = [];
            $jobsYaml = "";

            // --- TESTING ---
            if (in_array('testing', $selectedEnvs)) {
                $request->validate(['ip_testing' => 'required']);
                $host = $formatIp($request->ip_testing);
                $branches[] = 'testing';
                $jobsYaml .= $this->getJobTemplate('testing', 'testing', $host, $user, $sshKey, $service, $cmdStrategy);
            }

            // --- STAGING ---
            if (in_array('staging', $selectedEnvs)) {
                $request->validate(['ip_staging' => 'required']);
                $host = $formatIp($request->ip_staging);
                $branches[] = 'staging';
                $jobsYaml .= $this->getJobTemplate('staging', 'staging', $host, $user, $sshKey, $service, $cmdStrategy);
            }

            // --- PROD ---
            if (in_array('prod', $selectedEnvs)) {
                $request->validate(['ip_prod' => 'required']);
                $host = $formatIp($request->ip_prod);
                $branches[] = 'main';
                $jobsYaml .= $this->getJobTemplate('prod', 'main', $host, $user, $sshKey, $service, $cmdStrategy);
            }

            $branchList = "[" . implode(", ", $branches) . "]";
            $yaml = "name: Multi-Env Deploy ($service)\nrun-name: Pipeline $service ({$request->strategy}) 🚀\n\non:\n  push:\n    branches: $branchList\n\njobs:\n$jobsYaml";
        }

        return redirect()->route('pipelinegen.form')
            ->with('result', $yaml)
            ->with('success', 'Pipeline berhasil digenerate! 🚀')
            ->withInput();
    }

    // Helper Private untuk Template Job YAML (Agar kode lebih rapi)
    private function getJobTemplate($env, $branch, $host, $user, $sshKey, $service, $cmdStrategy)
    {
        return "
  deploy-$env:
    if: github.ref == 'refs/heads/$branch'
    runs-on: ubuntu-latest
    steps:
      - name: Checkout
        uses: actions/checkout@v3
      - name: SCP to Server
        uses: appleboy/scp-action@master
        with:
          host: $host
          username: $user
          key: $sshKey
          source: \".\"
          target: \"/opt/docker/$service-$env/\"
      - name: SSH Remote Command
        uses: appleboy/ssh-action@master
        with:
          host: $host
          username: $user
          key: $sshKey
          script: |
            cd /opt/docker/$service-$env
            $cmdStrategy
";
    }
}
