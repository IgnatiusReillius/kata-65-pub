# kata-pub

**Kata 65 para la especialidad fullstack PHP 1-10-25**

Continuamos con la kata anterior!

En este caso lo que queremos es simular el proceso de llegada de un cliente al pub/restaurante reservado. Básicamente queremos una lógica que nos sirva para que el cliente "acceda" al lugar reservado en caso de que todo sea correcto.

Puedes usar vuestro código fuente de la kata anterior o el de código de ejemplo del mentor.

**Mis comentarios**

Continuando con mi código anterior, he añadido la posibilidad de ir al bar. Esto da como resultado que la reserva desaparece, ya que los comensales se han sentado, han comido y se han ido.

He querido enfrentarme al problema teniendo en cuenta que puede haber más de una reserva con el mismo nombre, en cuya situación se pasa a la 2ª variable: preguntar el número de teléfono.