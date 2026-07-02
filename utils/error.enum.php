<?php

enum ErrorMessage: string {
    case LIBELLE_REQUIRED = "Le libellé est obligatoire";
    case LIBELLE_UNIQUE = "Ce libellé existe déjà";
    case NOM_REQUIRED = "Le nom est obligatoire";
    case TEL_REQUIRED = "Le telephone est obligatoire";
    case TEL_UNIQUE = "Le telephone exist deja";
}