<?php

namespace App;

enum TypeBiens: string
{
   case APPARTEMENT = 'appartement';
   case MAISON = 'maison';
   case TERRAIN = 'terrain';
   case VILLA = 'Villa';
   case STUDIO = 'Studio';
}
