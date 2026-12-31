#!/bin/bash

commit=$(git rev-parse --short HEAD)
dir_name=generatepress-ctd
filename=$dir_name-$commit.zip
rm -fv $dir_name*.zip
zip -rj "$filename" ./generatepress-ctd
