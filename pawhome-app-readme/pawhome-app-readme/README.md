# 🐾 PawHome App – Source Code & CI Pipeline

PawHome is a pet-adoption web app (PHP/CSS front end + MySQL database).
This repository (`pawhome-app-eks-project`) holds the **application code** and the **CI pipeline** (Jenkins → SonarQube → Docker → Amazon ECR).

> 🚀 Deployment to Kubernetes (EKS + ArgoCD) lives in the separate repo: **[pawhome-infra-gitops](https://github.com/Anjali0897/pawhome-infra-gitops)**

![GitHub repositories](images/00-github-repos.png)

---

## 📁 Repository structure

```
pawhome-app-eks-project/
├── database/        # MySQL schema / seed data
├── docs/            # Documentation
├── src/             # PawHome application source
├── .dockerignore
├── .gitignore
├── Dockerfile       # Builds the app image
├── Jenkinsfile      # CI pipeline definition
└── README.md
```

## 🧰 Tech stack

| Purpose | Tool |
|---|---|
| Source control | GitHub |
| CI | Jenkins (pipeline `mydeployment`) |
| Code quality | SonarQube (project `myproject`) |
| Container registry | Amazon ECR (repo `pawhome`, region `us-east-2`) |

## 🔁 CI flow

```
git push ──▶ Jenkins ──▶ SonarQube quality gate ──▶ Docker build ──▶ Amazon ECR
```

---

## ✅ Prerequisites

- AWS account + IAM user/role with ECR permissions
- Jenkins server with **Docker**, **AWS CLI** and **SonarScanner** installed
- A running **SonarQube** server
- Git installed locally

---

## Step 1 – Clone the repository

```bash
git clone https://github.com/Anjali0897/pawhome-app-eks-project.git
cd pawhome-app-eks-project
```

## Step 2 – Set up SonarQube

1. Open SonarQube → **Create Project** → name it `myproject`.
2. Generate a token: **My Account → Security → Generate Token**.
3. In Jenkins add it as a credential: **Manage Jenkins → Credentials → Secret text** (e.g. ID `sonar-token`).
4. Add the server in **Manage Jenkins → System → SonarQube servers**.

**Result:** Quality Gate **Passed** (0 vulnerabilities, 43 code smells, 83 lines of code).

![SonarQube](images/02-sonarqube.png)

## Step 3 – Create the Amazon ECR repository

```bash
aws ecr create-repository --repository-name pawhome --region us-east-2
```

Both images are stored in this one repo, separated by tag:

| Tag | Image |
|---|---|
| `app` | PawHome web application |
| `db` | MySQL database image |

## Step 4 – Create the Jenkins pipeline

1. Jenkins → **New Item** → name `mydeployment` → **Pipeline**.
2. Definition: **Pipeline script from SCM** → Git → this repo → script path `Jenkinsfile`.
3. Add AWS credentials in Jenkins (or attach an IAM role to the Jenkins server).
4. Click **Build Now**.

| # | Stage | What it does |
|---|---|---|
| 1 | **CheckOut** | Pulls source code from GitHub |
| 2 | **CQA** | Code Quality Analysis with SonarScanner |
| 3 | **QualityGate** | Waits for SonarQube pass/fail |
| 4 | **Build Images** | Builds `app` and `db` Docker images |
| 5 | **push** | Logs in to ECR and pushes both images |

**Result:** Build #6 – all stages green.

![Jenkins pipeline](images/01-jenkins-pipeline.png)

## Step 4.1 – Verify images in ECR

AWS Console → **ECR → Private registry → Repositories → pawhome → Images**

![ECR images](images/03-ecr-images.png)

Or via CLI:

```bash
aws ecr describe-images --repository-name pawhome --region us-east-2
```

## Step 5 – Hand over to GitOps

Copy the ECR image URIs and update the image fields in the **GitOps repo** (`deploy.yaml` and `statefulset.yaml`). ArgoCD will then deploy them to EKS automatically.

```
<account-id>.dkr.ecr.us-east-2.amazonaws.com/pawhome:app
<account-id>.dkr.ecr.us-east-2.amazonaws.com/pawhome:db
```

## Final result

After ArgoCD deploys, the app is live behind an AWS Load Balancer:

![PawHome website](images/04-pawhome-website.png)

---

## 🛠️ Troubleshooting

| Problem | Fix |
|---|---|
| `QualityGate` stage hangs | Add a SonarQube webhook: `http://<jenkins-url>/sonarqube-webhook/` |
| ECR push denied | Re-run ECR login; check IAM permissions of Jenkins |
| `docker: permission denied` in Jenkins | `sudo usermod -aG docker jenkins` and restart Jenkins |

## 👩‍💻 Author

**Anjali** – PawHome DevOps project
