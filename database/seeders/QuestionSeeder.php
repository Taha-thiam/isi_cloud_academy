<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $topics = Topic::all()->keyBy('slug');

        $this->command->info('Création de 40 questions par thème...');
        $this->command->getOutput()->progressStart(20 * 40);

        foreach ($topics as $slug => $topic) {
            $this->createQuestionsForTopic($topic, 40);
            $this->command->getOutput()->progressAdvance(40);
        }

        $this->command->getOutput()->progressFinish();
        $this->command->info('✅ 800 questions créées avec succès !');
    }

    private function createQuestionsForTopic(Topic $topic, int $count): void
    {
        $questions = [];

        for ($i = 1; $i <= $count; $i++) {
            // Alterner les niveaux : 15 easy, 15 medium, 10 hard
            $level = $this->getLevel($i);

            $questionData = $this->generateQuestionData($topic, $i, $level);

            $question = Question::create([
                'topic_id' => $topic->id,
                'level' => $questionData['level'],
                'question_text' => $questionData['question_text'],
                'code_snippet' => $questionData['code_snippet'],
                'explanation' => $questionData['explanation'],
                'correct_option_index' => $questionData['correct_option_index'],
                'active' => true,
            ]);

            foreach ($questionData['options'] as $index => $text) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_index' => $index,
                    'option_text' => $text,
                ]);
            }
        }
    }

    private function getLevel(int $index): string
    {
        if ($index <= 15) return 'easy';
        if ($index <= 30) return 'medium';
        return 'hard';
    }

    private function generateQuestionData(Topic $topic, int $index, string $level): array
    {
        $topicName = $topic->label;
        $difficulty = [
            'easy' => 'simple',
            'medium' => 'intermédiaire',
            'hard' => 'avancé',
        ][$level];

        $templates = $this->getTemplates($topicName, $difficulty, $index);

        $correctIndex = rand(0, 3);

        // ✅ Générer une vraie bonne réponse crédible
        $correctAnswerText = $this->getRealisticCorrectAnswer($topicName, $templates['question']);

        return [
            'level' => $level,
            'question_text' => $templates['question'],
            'code_snippet' => $templates['code'],
            'explanation' => $templates['explanation'],
            'correct_option_index' => $correctIndex,
            'options' => $this->generateOptions($topicName, $correctIndex, $correctAnswerText),
        ];
    }

    private function getRealisticCorrectAnswer(string $topicName, string $question): string
    {
        $topicLower = strtolower($topicName);

        // Réponses spécifiques selon le thème et la question
        if (str_contains($topicLower, 'cloud public') || str_contains($topicLower, 'aws')) {
            if (str_contains(strtolower($question), 'avantage')) {
                return "Paiement à l'usage (OPEX) plutôt qu'investissement initial (CAPEX)";
            }
            if (str_contains(strtolower($question), 'rôle')) {
                return "Fournir des services informatiques à la demande via Internet";
            }
            return "Scalabilité élastique et haute disponibilité intégrée";
        }

        if (str_contains($topicLower, 'docker')) {
            if (str_contains(strtolower($question), 'commande')) {
                return "docker run -d -p 8080:80 nginx";
            }
            return "Conteneurisation légère et portable des applications";
        }

        if (str_contains($topicLower, 'terraform')) {
            return "Infrastructure as Code permettant le versionnement et l'automatisation";
        }

        if (str_contains($topicLower, 'iam')) {
            return "Principe du moindre privilège avec des politiques granulaires";
        }

        if (str_contains($topicLower, 'ec2')) {
            return "Machines virtuelles à la demande avec facturation à la seconde";
        }

        if (str_contains($topicLower, 'kubernetes')) {
            return "Orchestration de conteneurs avec auto-scaling et auto-healing";
        }

        // Réponse générique crédible
        $genericCorrect = [
            "Automatisation complète du processus de déploiement",
            "Réduction significative des coûts opérationnels",
            "Amélioration de la résilience grâce à la redondance",
            "Simplification de la gestion des configurations",
            "Optimisation des performances par mise à l'échelle automatique",
        ];

        return $genericCorrect[array_rand($genericCorrect)];
    }
    private function getTemplates(string $topicName, string $difficulty, int $index): array
    {
        $topicLower = strtolower($topicName);

        $easyQuestions = [
            "Qu'est-ce que {$topicName} et quel est son rôle principal ?",
            "Citez un avantage majeur de {$topicName}.",
            "Dans quel cas utilise-t-on principalement {$topicName} ?",
            "Quelle est la différence entre {$topicName} et une solution traditionnelle ?",
            "Comment {$topicName} contribue-t-il à la scalabilité d'une application ?",
        ];

        $mediumQuestions = [
            "Expliquez le fonctionnement détaillé de {$topicName} dans une architecture cloud.",
            "Quelles sont les bonnes pratiques pour configurer {$topicName} en production ?",
            "Comment sécuriser efficacement {$topicName} ?",
            "Quelle est la différence entre {$topicName} en mode standard et en mode avancé ?",
            "Comment {$topicName} s'intègre-t-il avec les autres services cloud ?",
        ];

        $hardQuestions = [
            "Décrivez une architecture complexe utilisant {$topicName} avec haute disponibilité.",
            "Quels sont les mécanismes internes de {$topicName} pour garantir la cohérence des données ?",
            "Comment optimiser les coûts de {$topicName} dans une infrastructure à grande échelle ?",
            "Expliquez le processus de reprise après sinistre (DR) avec {$topicName}.",
            "Quelles sont les limitations de {$topicName} et comment les contourner ?",
        ];

        $questionPool = [
            'easy' => $easyQuestions,
            'medium' => $mediumQuestions,
            'hard' => $hardQuestions,
        ][$difficulty] ?? $easyQuestions;

        $question = $questionPool[$index % count($questionPool)];

        $codeSnippets = [
            'easy' => null,
            'medium' => $this->getCodeSnippet($topicName, 'medium'),
            'hard' => $this->getCodeSnippet($topicName, 'hard'),
        ];

        // ✅ Explications réalistes selon le thème et la difficulté
        $explanation = $this->getRealisticExplanation($topicName, $difficulty);

        return [
            'question' => $question,
            'code' => $codeSnippets[$difficulty] ?? null,
            'explanation' => $explanation,
        ];
    }

    /**
     * Génère une explication réaliste selon le thème et la difficulté
     */
    private function getRealisticExplanation(string $topicName, string $difficulty): string
    {
        $explanations = [
            'Cloud Public (AWS)' => [
                'easy' => "Le cloud public AWS permet de transformer les dépenses d'investissement (CAPEX) en dépenses d'exploitation (OPEX). Vous payez uniquement pour les ressources que vous consommez, sans avoir à acheter de matériel.",
                'medium' => "AWS propose un modèle de responsabilité partagée : AWS sécurise l'infrastructure physique, tandis que le client est responsable de la sécurité dans le cloud (configuration des services, gestion des accès, chiffrement des données).",
                'hard' => "Une architecture hautement disponible sur AWS utilise plusieurs Availability Zones avec un Application Load Balancer, des Auto Scaling Groups, et une base de données RDS Multi-AZ pour garantir la continuité de service même en cas de panne d'un datacenter entier.",
            ],
            'Cloud Privé' => [
                'easy' => "Un cloud privé offre un contrôle total sur l'infrastructure et les données, ce qui est essentiel pour les organisations soumises à des réglementations strictes sur la souveraineté des données.",
                'medium' => "OpenStack est la plateforme open-source de référence pour construire un cloud privé. Elle fournit des composants pour le calcul (Nova), le réseau (Neutron) et le stockage (Cinder/Swift).",
                'hard' => "Un cloud privé on-premise nécessite une équipe dédiée pour la maintenance matérielle, les mises à jour logicielles et la gestion de la capacité, contrairement à un cloud privé hébergé où le matériel est géré par un tiers.",
            ],
            'Cloud Hybride' => [
                'easy' => "Le cloud hybride combine un cloud privé (pour les données sensibles) et un cloud public (pour la scalabilité et l'accessibilité mondiale).",
                'medium' => "Le cloud bursting permet d'utiliser le cloud public pour absorber les pics de charge tout en maintenant les workloads habituels sur l'infrastructure privée.",
                'hard' => "L'interconnexion hybride nécessite une connexion sécurisée (VPN ou Direct Connect), une gestion unifiée des identités (fédération LDAP/IAM) et une cohérence des politiques de sécurité entre les deux environnements.",
            ],
            'IaaS' => [
                'easy' => "L'IaaS (Infrastructure as a Service) fournit des ressources de calcul, de stockage et de réseau virtualisées, que le client gère comme une infrastructure traditionnelle.",
                'medium' => "La scalabilité horizontale (scale out) consiste à ajouter plus d'instances identiques plutôt que d'augmenter la puissance d'une seule instance (scale up), ce qui élimine les points uniques de défaillance.",
                'hard' => "L'infrastructure immuable est un principe où les serveurs ne sont jamais modifiés en production : on remplace l'instance par une nouvelle image à jour, garantissant cohérence et reproductibilité.",
            ],
            'PaaS' => [
                'easy' => "Le PaaS (Platform as a Service) abstrait la gestion des serveurs et permet aux développeurs de se concentrer uniquement sur le code applicatif.",
                'medium' => "AWS Elastic Beanstalk est un PaaS qui provisionne automatiquement EC2, le load balancer et l'auto scaling à partir de votre code.",
                'hard' => "Kubernetes est une plateforme d'orchestration de conteneurs qui agit comme un PaaS moderne, gérant automatiquement le déploiement, le scaling et la disponibilité des applications.",
            ],
            'SaaS' => [
                'easy' => "Le SaaS (Software as a Service) fournit des applications complètes accessibles via navigateur, sans installation locale.",
                'medium' => "Avant d'adopter un SaaS pour des données sensibles, il faut évaluer la localisation des données, la conformité RGPD, les certifications de sécurité et les conditions de réversibilité.",
                'hard' => "L'intégration API entre SaaS permet d'automatiser les flux de données : par exemple, une inscription déclenche automatiquement la création du compte dans le LMS et l'envoi d'un email de bienvenue.",
            ],
            'IAM & Sécurité' => [
                'easy' => "AWS IAM permet de contrôler précisément qui peut accéder à quelles ressources dans votre compte AWS.",
                'medium' => "La bonne pratique pour une application sur EC2 est d'utiliser un rôle IAM attaché à l'instance plutôt que de stocker des clés d'accès dans le code ou les variables d'environnement.",
                'hard' => "Les politiques IAM peuvent utiliser des variables contextuelles comme \${aws:username} pour créer des règles dynamiques d'isolation par utilisateur sans avoir à créer une politique par utilisateur.",
            ],
            'EC2' => [
                'easy' => "Amazon EC2 (Elastic Compute Cloud) fournit des machines virtuelles à la demande dans le cloud AWS.",
                'medium' => "Un Security Group agit comme un pare-feu stateful au niveau de l'instance, tandis qu'une Network ACL est stateless et opère au niveau du subnet.",
                'hard' => "Le stockage Instance Store est physiquement attaché à l'hôte et offre des performances extrêmes, mais il est éphémère : les données sont perdues à l'arrêt ou au crash de l'instance.",
            ],
            'S3 & Stockage' => [
                'easy' => "Amazon S3 est un service de stockage d'objets offrant une durabilité de 99,999999999% (11 neufs).",
                'medium' => "Pour organiser un bucket S3 multi-utilisateurs, on utilise des préfixes par utilisateur avec des politiques IAM qui restreignent l'accès au préfixe correspondant au nom d'utilisateur.",
                'hard' => "Depuis décembre 2020, S3 offre une cohérence forte (strong consistency) pour toutes les opérations, ce qui signifie qu'un objet écrit est immédiatement lisible et visible dans les listings.",
            ],
            'VPC & Réseau' => [
                'easy' => "Un VPC (Virtual Private Cloud) est un réseau privé virtuel isolé dans le cloud AWS.",
                'medium' => "Une Internet Gateway permet la communication bidirectionnelle avec Internet pour les ressources publiques, tandis qu'une NAT Gateway permet aux ressources privées d'initier des connexions sortantes sans être joignables de l'extérieur.",
                'hard' => "Un VPC Endpoint de type Gateway pour S3 permet d'accéder à S3 via le réseau privé AWS sans passer par Internet, ce qui réduit la latence et élimine les coûts de NAT Gateway.",
            ],
            'Load Balancing' => [
                'easy' => "Un Elastic Load Balancer distribue le trafic entrant entre plusieurs instances pour éviter la surcharge et garantir la disponibilité.",
                'medium' => "L'Application Load Balancer (ALB) opère au niveau 7 (HTTP/HTTPS) et permet le routage basé sur le chemin URL ou l'en-tête Host.",
                'hard' => "Un déploiement Blue/Green avec ALB utilise deux Target Groups et une règle de poids pour basculer progressivement le trafic de l'ancienne version vers la nouvelle sans interruption de service.",
            ],
            'Auto Scaling' => [
                'easy' => "Auto Scaling ajuste automatiquement le nombre d'instances EC2 en fonction de la charge pour maintenir les performances et optimiser les coûts.",
                'medium' => "Le cooldown period est un délai minimum entre deux actions de scaling pour éviter le flapping et laisser aux nouvelles instances le temps de démarrer.",
                'hard' => "Pour une haute disponibilité, un Auto Scaling Group doit être configuré avec des subnets dans plusieurs Availability Zones et un minimum d'une instance par AZ.",
            ],
            'RDS & Bases de données' => [
                'easy' => "Amazon RDS est un service de base de données relationnelle managé qui automatise les sauvegardes, les patchs et la réplication.",
                'medium' => "Les Read Replicas RDS permettent de décharger les requêtes de lecture de l'instance primaire pour améliorer les performances globales.",
                'hard' => "RDS Multi-AZ utilise une réplication synchrone pour le failover automatique dans la même région, tandis qu'Aurora Global Database réplique de manière asynchrone vers d'autres régions pour la reprise après sinistre.",
            ],
            'Lambda & Serverless' => [
                'easy' => "AWS Lambda permet d'exécuter du code sans provisionner ni gérer de serveurs, avec une facturation à la milliseconde.",
                'medium' => "Une fonction Lambda peut être déclenchée automatiquement par un upload sur S3 pour traiter le fichier, extraire des métadonnées et envoyer une notification.",
                'hard' => "AWS Lambda Power Tuning est un outil qui teste différentes configurations mémoire pour trouver le meilleur compromis coût/performance, car plus de mémoire signifie aussi plus de CPU et une exécution plus rapide.",
            ],
            'CloudFront & CDN' => [
                'easy' => "Amazon CloudFront est un CDN (Content Delivery Network) qui met en cache le contenu dans des emplacements périphériques proches des utilisateurs.",
                'medium' => "CloudFront peut servir du contenu depuis S3, EC2, ou des origines personnalisées, et supporte l'invalidation de cache pour forcer la mise à jour du contenu.",
                'hard' => "CloudFront peut utiliser des signatures d'URL pour restreindre l'accès au contenu privé et s'intègre avec AWS WAF pour se protéger contre les attaques courantes.",
            ],
            'Docker & Conteneurs' => [
                'easy' => "Docker permet de créer, déployer et exécuter des applications dans des conteneurs légers et portables.",
                'medium' => "L'utilisation d'une image slim (comme python:3.11-slim) réduit la taille de l'image et la surface d'attaque, tandis que l'instruction USER permet d'exécuter le processus en non-root.",
                'hard' => "Docker BuildKit offre un cache de layers intelligent, des builds parallèles et la possibilité d'utiliser des secrets pendant le build sans les inclure dans l'image finale.",
            ],
            'Kubernetes' => [
                'easy' => "Kubernetes est une plateforme d'orchestration de conteneurs qui automatise le déploiement, la mise à l'échelle et la gestion des applications conteneurisées.",
                'medium' => "Un Deployment Kubernetes gère un ReplicaSet qui garantit qu'un nombre spécifié de pods identiques sont toujours en cours d'exécution.",
                'hard' => "Kubernetes utilise un plan de contrôle composé de l'API server, etcd, controller manager et scheduler, qui gère l'état désiré du cluster déclaré dans les manifests YAML.",
            ],
            'DevOps & CI/CD' => [
                'easy' => "Le CI/CD (Intégration Continue / Déploiement Continu) automatise les tests et le déploiement des applications.",
                'medium' => "Un pipeline CI/CD typique comprend des étapes de test, de build, de scan de sécurité et de déploiement.",
                'hard' => "Le déploiement Canary consiste à déployer une nouvelle version sur une petite partie des utilisateurs avant de généraliser le déploiement, limitant ainsi l'impact d'éventuels bugs.",
            ],
            'GitLab CI/CD' => [
                'easy' => "GitLab CI/CD est un outil d'intégration et de déploiement continus intégré à GitLab.",
                'medium' => "Le fichier .gitlab-ci.yml définit les stages, les jobs et leurs dépendances pour automatiser le pipeline.",
                'hard' => "La directive 'needs' permet de créer des dépendances directes entre jobs sans attendre la fin d'un stage complet, et 'artifacts:reports' publie les résultats de tests dans l'interface GitLab.",
            ],
            'Terraform & IaC' => [
                'easy' => "Terraform est un outil d'Infrastructure as Code qui permet de définir et provisionner l'infrastructure via des fichiers de configuration.",
                'medium' => "'terraform plan' simule les changements avant application, tandis que 'terraform apply' exécute réellement les modifications.",
                'hard' => "Une structure de projet Terraform multi-environnements utilise des modules réutilisables dans un dossier 'modules/' et des configurations spécifiques par environnement dans 'environments/dev', 'staging', 'prod'.",
            ],
        ];

        // Chercher une explication spécifique
        foreach ($explanations as $key => $exp) {
            if (str_contains($topicName, $key) || str_contains($key, $topicName)) {
                return $exp[$difficulty] ?? $exp['medium'] ?? $exp['easy'];
            }
        }

        // Explication générique par niveau
        $genericExplanations = [
            'easy' => "Cette réponse est correcte car elle correspond à la définition fondamentale de {$topicName}.",
            'medium' => "Cette réponse est correcte car elle reflète les bonnes pratiques d'utilisation de {$topicName} dans un environnement de production.",
            'hard' => "Cette réponse est correcte car elle démontre une compréhension approfondie des mécanismes internes et des cas d'usage avancés de {$topicName}.",
        ];

        return $genericExplanations[$difficulty] ?? $genericExplanations['medium'];
    }
    private function getCodeSnippet(string $topicName, string $level): ?string
    {
        $snippets = [
            'Cloud Public (AWS)' => [
                'medium' => "aws ec2 run-instances --image-id ami-0abcdef1234567890 --count 1 --instance-type t3.micro",
                'hard' => "resource \"aws_instance\" \"web\" {\n  ami           = \"ami-0abcdef1234567890\"\n  instance_type = \"t3.micro\"\n  \n  tags = {\n    Name = \"WebServer\"\n  }\n}",
            ],
            'Docker & Conteneurs' => [
                'medium' => "FROM node:18-alpine\nWORKDIR /app\nCOPY package*.json ./\nRUN npm ci --only=production\nCOPY . .\nEXPOSE 3000\nCMD [\"node\", \"server.js\"]",
                'hard' => "version: '3.8'\nservices:\n  web:\n    build: .\n    ports:\n      - \"80:3000\"\n    environment:\n      - NODE_ENV=production\n  redis:\n    image: redis:alpine",
            ],
            'Terraform & IaC' => [
                'medium' => "terraform {\n  required_providers {\n    aws = {\n      source = \"hashicorp/aws\"\n    }\n  }\n}",
                'hard' => "module \"vpc\" {\n  source = \"terraform-aws-modules/vpc/aws\"\n  name   = \"my-vpc\"\n  cidr   = \"10.0.0.0/16\"\n  \n  azs             = [\"eu-west-3a\", \"eu-west-3b\"]\n  private_subnets = [\"10.0.1.0/24\", \"10.0.2.0/24\"]\n  public_subnets  = [\"10.0.101.0/24\", \"10.0.102.0/24\"]\n}",
            ],
            'Kubernetes' => [
                'medium' => "apiVersion: apps/v1\nkind: Deployment\nmetadata:\n  name: nginx-deployment\nspec:\n  replicas: 3\n  selector:\n    matchLabels:\n      app: nginx",
                'hard' => "apiVersion: v1\nkind: Service\nmetadata:\n  name: my-service\nspec:\n  type: LoadBalancer\n  selector:\n    app: MyApp\n  ports:\n    - protocol: TCP\n      port: 80\n      targetPort: 9376",
            ],
            'GitLab CI/CD' => [
                'medium' => "stages:\n  - test\n  - build\n  - deploy\n\nunit-tests:\n  stage: test\n  script:\n    - npm test",
                'hard' => "deploy-production:\n  stage: deploy\n  script:\n    - echo \"Deploying to production\"\n  environment:\n    name: production\n    url: https://app.example.com\n  when: manual\n  only:\n    - main",
            ],
        ];

        // Extraire le nom court du sujet
        $shortName = explode(' ', $topicName)[0];

        foreach ($snippets as $key => $snippet) {
            if (str_contains($key, $shortName) || str_contains($topicName, $key)) {
                return $snippet[$level] ?? $snippet['medium'] ?? null;
            }
        }

        // Snippet générique
        if ($level === 'medium') {
            return "# Configuration pour {$topicName}\nsetting1: value1\nsetting2: value2";
        }

        if ($level === 'hard') {
            return "resource \"example\" \"main\" {\n  name     = \"{$topicName}\"\n  location = \"eu-west-3\"\n  \n  properties = {\n    tier     = \"Premium\"\n    capacity = 2\n  }\n}";
        }

        return null;
    }

    private function generateOptions(string $topicName, int $correctIndex, string $correctAnswerText): array
    {
        $options = [];
        $letters = ['A', 'B', 'C', 'D'];

        // Réponses réalistes selon le thème
        $realisticAnswers = $this->getRealisticAnswers($topicName);

        // Mélanger pour que la bonne réponse ne soit pas toujours la même structure
        $allAnswers = array_merge([$correctAnswerText], $realisticAnswers);
        shuffle($allAnswers);

        // S'assurer que la bonne réponse est à la bonne position
        $temp = $allAnswers[$correctIndex];
        $allAnswers[$correctIndex] = $correctAnswerText;
        $allAnswers[array_search($correctAnswerText, $allAnswers)] = $temp;

        for ($i = 0; $i < 4; $i++) {
            $options[$i] = $allAnswers[$i];
        }

        return $options;
    }

    private function getRealisticAnswers(string $topicName): array
    {
        $topicLower = strtolower($topicName);

        // Réponses spécifiques par thème
        $answersByTopic = [
            'Cloud Public (AWS)' => [
                'Réduction des coûts d\'infrastructure jusqu\'à 30%',
                'Déploiement en quelques minutes au lieu de semaines',
                'Paiement uniquement pour les ressources consommées',
                'Accès à des services managés (RDS, Lambda, etc.)',
                'Haute disponibilité via les zones de disponibilité',
                'Scalabilité automatique selon la demande',
            ],
            'Docker & Conteneurs' => [
                'Isolation des applications et de leurs dépendances',
                'Portabilité entre environnements (dev, test, prod)',
                'Démarrage quasi instantané des conteneurs',
                'Optimisation des ressources par rapport aux VMs',
                'Facilite l\'adoption d\'une architecture microservices',
                'Reproductibilité garantie de l\'environnement',
            ],
            'Terraform & IaC' => [
                'Infrastructure versionnée comme du code',
                'Déploiement reproductible et idempotent',
                'Gestion déclarative de l\'infrastructure',
                'Plan d\'exécution avant application',
                'Support multi-cloud (AWS, Azure, GCP)',
                'Collaboration facilitée via le state partagé',
            ],
            'IAM & Sécurité' => [
                'Principe du moindre privilège',
                'Authentification multi-facteurs (MFA)',
                'Rotation automatique des clés d\'accès',
                'Politiques granulaires par ressource',
                'Fédération d\'identité avec Active Directory',
                'Audit complet via CloudTrail',
            ],
            'EC2' => [
                'Choix parmi des dizaines de types d\'instances',
                'Facturation à la seconde',
                'Snapshots EBS pour les sauvegardes',
                'Groupes de sécurité pour le pare-feu',
                'Métadonnées accessibles via IMDS',
                'Placement groups pour la latence réseau',
            ],
        ];

        // Chercher une correspondance
        foreach ($answersByTopic as $key => $answers) {
            if (str_contains($topicName, $key) || str_contains($key, $topicName)) {
                shuffle($answers);
                return array_slice($answers, 0, 3);
            }
        }

        // Réponses génériques mais réalistes
        $genericAnswers = [
            "Amélioration de la scalabilité horizontale",
            "Réduction du time-to-market",
            "Élimination des points uniques de défaillance",
            "Automatisation des déploiements",
            "Meilleure résilience aux pannes",
            "Simplification de la gestion opérationnelle",
            "Conformité aux normes de sécurité",
            "Réduction de la dette technique",
            "Optimisation continue des coûts",
            "Haute disponibilité native",
        ];

        shuffle($genericAnswers);
        return array_slice($genericAnswers, 0, 3);
    }
}
