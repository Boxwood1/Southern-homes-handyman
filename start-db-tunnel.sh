#!/bin/bash
# Forwards local 3309 -> Hostinger MySQL 3306 over SSH.
# Keep this window open while using local WordPress.
set -e
echo "Starting SSH DB tunnel: 127.0.0.1:3309 -> 141.136.33.212:3306"
echo "Enter your Hostinger SSH password when prompted."
echo "Leave this window open."
exec ssh -p 65002 -L 3309:127.0.0.1:3306 \
  -o ExitOnForwardFailure=yes \
  -o ServerAliveInterval=30 \
  u541073603@141.136.33.212 -N
