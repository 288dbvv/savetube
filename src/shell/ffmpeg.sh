#!/bin/sh
/usr/bin/ffmpeg -i $1 -i $2 -c:v $5 -c:a $6 $3 >/dev/null 2>$4
echo 'done' >> $4