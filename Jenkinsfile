pipeline {
  agent any
  environment {
    ACCOUNT = '<account-id>'
    REGION  = 'us-east-2'
    REPO    = "${ACCOUNT}.dkr.ecr.${REGION}.amazonaws.com/pawhome"
    TAG     = "${BUILD_NUMBER}"
  }
  stages {
    stage('CheckOut') { steps { checkout scm } }
    stage('CQA') { steps { withSonarQubeEnv('sonar') { sh 'sonar-scanner -Dsonar.projectKey=pawhome -Dsonar.sources=src' } } }
    stage('QualityGate') { steps { timeout(time: 5, unit: 'MINUTES') { waitForQualityGate abortPipeline: true } } }
    stage('Build Images') {
      steps {
        sh 'docker build -t $REPO:app-$TAG .'
        sh 'docker build -t $REPO:db-$TAG database'
      }
    }
    stage('push') {
      steps {
        sh 'aws ecr get-login-password --region $REGION | docker login --username AWS --password-stdin $ACCOUNT.dkr.ecr.$REGION.amazonaws.com'
        sh 'docker push $REPO:app-$TAG && docker push $REPO:db-$TAG'
      }
    }
    stage('Update manifests') { // GitOps: Argo CD deploys the tag committed here
      steps {
        withCredentials([usernamePassword(credentialsId: 'github-creds', usernameVariable: 'GU', passwordVariable: 'GT')]) {
          sh '''
            rm -rf infra && git clone https://$GU:$GT@github.com/<your-user>/pawhome-infra.git infra
            cd infra
            sed -i "s#image: .*pawhome:app.*#image: $REPO:app-$TAG#" deploy.yaml
            sed -i "s#image: .*pawhome:db.*#image: $REPO:db-$TAG#" statefulset.yaml
            git config user.email ci@jenkins && git config user.name jenkins
            git commit -am "ci: release $TAG" && git push
          '''
        }
      }
    }
  }
}
