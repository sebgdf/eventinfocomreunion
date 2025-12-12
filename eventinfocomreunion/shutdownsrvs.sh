#!/bin/bash
dest=$1

if [[ 'prt1' = $dest || 'all' = $dest ]] ; then
    #dabord pc portable
    ssh  root@192.168.1.86 "shutdown 0"
fi
if [[ 'srv1' = $dest || 'all' = $dest ]] ; then
    ssh  root@192.168.1.54 "shutdown 0"
fi
if [[ 'srv2' = $dest || 'all' = $dest ]] ; then
    ssh root@192.168.1.239 "shutdown 0"
fi

exit 0