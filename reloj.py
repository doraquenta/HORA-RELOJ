hora=int(input("Ingrese la hora: "))
minutos=int(input("Ingrese los minutos: "))
print(f"La hora era {hora} : {minutos}")
hora=(12-hora)%12
minutos=(60-minutos)%60
if minutos!=0:
    hora=(hora-1)%12
print(f"La hora es {hora} : {minutos}")