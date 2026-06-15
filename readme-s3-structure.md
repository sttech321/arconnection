# S3 Buckets Structure
Check *.env* file to check the AWS_BUCKET=... and AWS_BUCKET_TRASH=... names

### AWS_BUCKET
Ads and augmentations bucket
```
AWS_BUCKET
│
└───ads
│   │
│   └─── videos
│       │   no_transcoded_video.qt
│       │   transcoded_video.mp4
│   
└─── augmentations
    │
    └─── cloud_a_experience1 (n)
    │   │   cta.png
    │   │   logo.png
    │   │   transcoded_video.mp4
    │   │   metadata.txt
    │
    └─── cloud_b_experience1 (n+1)
    │   │   cta.png
    │   │   logo.png
    │   │   video.mp4
    │   │   metadata.txt
    │
    └─── videos
        │   no_transcoded_video.qt
```
### AWS_BUCKET2
```
AWS_BUCKET2
│   
└─── ads
│    │   
│    └─── video
│        │  video.*
│   
└─── campaigns
│   │   
│   └─── brand-logo
│       │  logo.png
│   
└─── cta_buttons
│   │   
│   └─── images
│       │  image.png
│   
└─── storage
│   │   
│   └─── uploads
│       │  image.*
│   
└─── tempimages
│    │  image.png
│   
└─── videos
    │  video.*
```
### AWS_BUCKET3

```
AWS_BUCKET3
│
└─── augmentations
    │
    └─── cloud_a_experience1 (n)
    │   │   metadata.txt
    │
    └─── cloud_b_experience1 (n+1)
        │   metadata.txt
```

### AWS_BUCKET_TRASH
long-term storage bucket which can be cleaned out based on compliance requirements
```
AWS_BUCKET_TRASH
│
└─── cloud_c
│    │
│    └─── experience_1 (n)
│    │   │   cta.png
│    │   │   logo.png
│    │   │   video.mp4
│    │   │   metadata.txt
│    │
│    └─── experience_2 (n+1)
│        │   cta.png
│        │   logo.png
│        │   video.mp4
│        │   metadata.txt
│
└─── cloud_d
    │
    └─── experience_1 (n)
        │   cta.png
        │   logo.png
        │   video.mp4
        │   metadata.txt
```