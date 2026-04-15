<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            ['slug' => 'cloud_public',  'label' => 'Cloud Public (AWS)',      'icon' => '☁️',  'color' => '#2563eb', 'sort_order' => 1],
            ['slug' => 'cloud_prive',   'label' => 'Cloud Privé',             'icon' => '🏢',  'color' => '#7c3aed', 'sort_order' => 2],
            ['slug' => 'cloud_hybride', 'label' => 'Cloud Hybride',           'icon' => '🔀',  'color' => '#0d9488', 'sort_order' => 3],
            ['slug' => 'iaas',          'label' => 'IaaS',                    'icon' => '🖥️',  'color' => '#ea580c', 'sort_order' => 4],
            ['slug' => 'paas',          'label' => 'PaaS',                    'icon' => '⚙️',  'color' => '#16a34a', 'sort_order' => 5],
            ['slug' => 'saas',          'label' => 'SaaS',                    'icon' => '📱',  'color' => '#db2777', 'sort_order' => 6],
            ['slug' => 'iam',           'label' => 'IAM & Sécurité',          'icon' => '🔐',  'color' => '#d97706', 'sort_order' => 7],
            ['slug' => 'ec2',           'label' => 'EC2',                     'icon' => '💻',  'color' => '#f97316', 'sort_order' => 8],
            ['slug' => 's3',            'label' => 'S3 & Stockage',           'icon' => '🗄️',  'color' => '#0891b2', 'sort_order' => 9],
            ['slug' => 'vpc',           'label' => 'VPC & Réseau',            'icon' => '🌐',  'color' => '#4f46e5', 'sort_order' => 10],
            ['slug' => 'elb',           'label' => 'Load Balancing',          'icon' => '⚖️',  'color' => '#65a30d', 'sort_order' => 11],
            ['slug' => 'autoscaling',   'label' => 'Auto Scaling',            'icon' => '📊',  'color' => '#2563eb', 'sort_order' => 12],
            ['slug' => 'rds',           'label' => 'RDS & Bases de données',  'icon' => '🗃️',  'color' => '#7c3aed', 'sort_order' => 13],
            ['slug' => 'lambda',        'label' => 'Lambda & Serverless',     'icon' => '⚡',  'color' => '#f97316', 'sort_order' => 14],
            ['slug' => 'cloudfront',    'label' => 'CloudFront & CDN',        'icon' => '🚀',  'color' => '#0d9488', 'sort_order' => 15],
            ['slug' => 'docker',        'label' => 'Docker & Conteneurs',     'icon' => '🐳',  'color' => '#2563eb', 'sort_order' => 16],
            ['slug' => 'kubernetes',    'label' => 'Kubernetes',              'icon' => '☸️',  'color' => '#4f46e5', 'sort_order' => 17],
            ['slug' => 'devops',        'label' => 'DevOps & CI/CD',          'icon' => '🔄',  'color' => '#16a34a', 'sort_order' => 18],
            ['slug' => 'gitlab_ci',     'label' => 'GitLab CI/CD',            'icon' => '🦊',  'color' => '#ea580c', 'sort_order' => 19],
            ['slug' => 'terraform',     'label' => 'Terraform & IaC',         'icon' => '🏗️',  'color' => '#7c3aed', 'sort_order' => 20],
        ];

        foreach ($topics as $topic) {
            Topic::updateOrCreate(
                ['slug' => $topic['slug']],
                array_merge($topic, [
                    'active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('20 thèmes créés avec succès !');
    }
}
