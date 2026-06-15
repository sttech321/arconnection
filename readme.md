## About ARArtisan

ARArtisan is a cloud platform for user created integration and deployment of Video Based Augmented Reality and 3d Augmented Reality.

This repository holds the development code of the web app portion of ARArtisan's array of AR Creation and AR Viewing tools.
Copyright 2019 Robert E. McKeever Destinova LLC, All rights reserved.
# ARArtisan_1.0.0

Deployment overview
====

This application is deployed using AWS Elastic Beanstalk. It uses a docker container that can be found in AWS ECR repository:
https://eu-west-1.console.aws.amazon.com/ecr/repositories/arartisan/?region=eu-west-1


Build for ECR:


```bash
docker build -t arartisan phpdocker/php-fpm
```

Tag:

```bash
docker tag arartisan:latest 176577321654.dkr.ecr.us-east-1.amazonaws.com/arartisan:latest
```

Authenticate before pushing (optional)

```bash
$(aws ecr get-login --region us-east-1 --no-include-email)
```

Push

```bash
docker push 176577321654.dkr.ecr.us-east-1.amazonaws.com/arartisan:latest
```

```bash
eb create staging --elb-type application --database.engine mysql --database.instance db.t2.micro --database.password  --database.username app

```