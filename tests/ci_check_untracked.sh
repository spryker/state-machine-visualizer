#!/usr/bin/env bash

cd src/Spryker
if [ -z "$(git add -n -A)" ] ; then
    echo "no untracked files in src/Spryker, all good" ;
else
    git add -n -A
    exit 1
fi
cd -

cd src/SprykerShop
if [ -z "$(git add -n -A)" ] ; then
    echo "no untracked files in src/SprykerShop, all good" ;
else
    git add -n -A
    exit 1
fi
cd -

cd src/SprykerFeature
if [ -z "$(git add -n -A)" ] ; then
    echo "no untracked files in src/SprykerFeature, all good" ;
else
    git add -n -A
    exit 1
fi
cd -

if [ -z "$(git add src tests -n -A)" ] ; then
    echo "no untracked files in src/tests, all good" ;
else
    git add src tests -n -A
    exit 1
fi

exit 0
